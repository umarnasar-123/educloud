<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Models\Accounts\Finance\CreateTaxNature;
use App\Models\Accounts\Finance\CreateTaxSection;
use App\Models\Accounts\Finance\CreateHeadOfTaxation;
use App\Models\Accounts\Finance\CreateTaxPayerStatus;
use App\Models\Accounts\Finance\CreateTypeOfTaxation;

class TaxController extends Controller
{
    ///////////////   HEAD OF TAXATION   \\\\\\\\\\\\\\\\\\\\

    public function headoftaxationCreate()
    {
        $data_acc = DB::table('acc_head_of_taxation')
            ->select('acc_head_of_taxation.*', 'acc_companies.company_name as company_name')
            ->join('acc_companies', 'acc_head_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->where('acc_head_of_taxation.status', 'Active')
            ->orderby('acc_head_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_head_of_taxation.create', compact('data_acc'));
    }

    public function headoftaxationList()
    {
        $data_acc = DB::table('acc_head_of_taxation')
            ->select('acc_head_of_taxation.*', 'acc_companies.company_name as company_name')
            ->join('acc_companies', 'acc_head_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->where('acc_head_of_taxation.status', 'Active')
            ->orderby('acc_head_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_head_of_taxation.index', compact('data_acc'));
    }

    public function headoftaxationStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'head_of_taxation' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'head_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateHeadOfTaxation::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'head_of_taxation' => strtoupper($data['head_of_taxation']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/headoftaxation/create')->with('success', 'Record Added Successfully');
    }

    public function headoftaxationEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_head_of_taxation')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_head_of_taxation.edit")->with(['data' => $data]);
    }

    public function headoftaxationUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                // 'head_of_taxation_code' => 'required',
                'head_of_taxation' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                // 'head_of_taxation_code.required'=>'This Field is Required',
                'head_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateHeadOfTaxation::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        // $edit_data->head_of_taxation_code=strtoupper($input['head_of_taxation_code']);
        $edit_data->head_of_taxation = strtoupper($input['head_of_taxation']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/headoftaxation/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_forheadoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $head_of_taxation = strtoupper($input['head_of_taxation']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and head_of_taxation='" . $head_of_taxation . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_taxation where head_of_taxation='" . $head_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title'     => $company_title,
                'duplicate_error'     => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_forheadoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $head_of_taxation = strtoupper($input['head_of_taxation']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_head_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and head_of_taxation='" . $head_of_taxation . "'");
        $check_duplicate_1 = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_head_of_taxation where head_of_taxation='" . $head_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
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


    ///////////////   TYPE OF TAXATION   \\\\\\\\\\\\\\\\\\\\

    public function typeoftaxationCreate()
    {
        //    $data_acc=DB::table('acc_type_of_taxation')->where('status','Active')->orderby('id','DESC')->get();
        $data_acc = DB::table('acc_type_of_taxation')
            ->select('acc_type_of_taxation.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_type_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_type_of_taxation.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_type_of_taxation.status', 'Active')
            ->orderby('acc_type_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_type_of_taxation.create', compact('data_acc'));
    }

    public function typeoftaxationList()
    {
        //    $data_acc=DB::table('acc_type_of_taxation')->where('status','Active')->orderby('id','DESC')->get();
        $data_acc = DB::table('acc_type_of_taxation')
            ->select('acc_type_of_taxation.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_type_of_taxation.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_type_of_taxation.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_type_of_taxation.status', 'Active')
            ->orderby('acc_type_of_taxation.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_type_of_taxation.index', compact('data_acc'));
    }

    public function typeoftaxationStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'type_of_taxation' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTypeOfTaxation::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'type_of_taxation' => strtoupper($data['type_of_taxation']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/typeoftaxation/create')->with('success', 'Record Added Successfully');
    }

    public function typeoftaxationEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_type_of_taxation')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_type_of_taxation.edit")->with(['data' => $data]);
    }

    public function typeoftaxationUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                //    'type_of_taxation_code' => 'required'
                'type_of_taxation' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTypeOfTaxation::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        //    $edit_data->type_of_taxation_code=strtoupper($input['type_of_taxation_code']);
        $edit_data->type_of_taxation = strtoupper($input['type_of_taxation']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/typeoftaxation/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortypeoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation = strtoupper($input['type_of_taxation']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_type_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation='" . $type_of_taxation . "' and type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_type_of_taxation where type_of_taxation='" . $type_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }


    public function get_headoftaxationtitlebyid_fortypeoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation = strtoupper($input['type_of_taxation']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_type_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation='" . $type_of_taxation . "' and type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_type_of_taxation where type_of_taxation='" . $type_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];


        return response()->json($output);
    }

    public function checkduplicate_fortypeoftaxation(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation = strtoupper($input['type_of_taxation']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_type_of_taxation where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation='" . $type_of_taxation . "' and type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_type_of_taxation where type_of_taxation='" . $type_of_taxation . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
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

    ///////////////   TAX SECTION   \\\\\\\\\\\\\\\\\\\\


    public function taxsectionCreate()
    {
        $data_acc = DB::table('acc_tax_section')
            ->select('acc_tax_section.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_tax_section.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_section.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_section.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_tax_section.status', 'Active')
            ->orderby('acc_tax_section.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_section.create', compact('data_acc'));
    }

    public function taxsectionList()
    {
        $data_acc = DB::table('acc_tax_section')
            ->select('acc_tax_section.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_tax_section.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_section.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_section.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_tax_section.status', 'Active')
            ->orderby('acc_tax_section.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_section.index', compact('data_acc'));
    }


    public function taxsectionStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'tax_section_code' => 'required',
                'tax_section' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'tax_section_code.required' => 'This Field is Required',
                'tax_section.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTaxSection::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'tax_section_code' => strtoupper($data['tax_section_code']),
                'tax_section' => strtoupper($data['tax_section']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/taxsection/create')->with('success', 'Record Added Successfully');
    }


    public function taxsectionEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_tax_section')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_tax_section.edit")->with(['data' => $data]);
    }

    public function taxsectionUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                // 'tax_section_code' => 'required',
                'tax_section' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                //  'tax_section_code.required'=>'This Field is Required',
                'tax_section.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTaxSection::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $edit_data->type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        //  $edit_data->tax_section_code=strtoupper($input['tax_section_code']);
        $edit_data->tax_section = strtoupper($input['tax_section']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/taxsection/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }

        $typeoftaxation_list = DB::table('acc_type_of_taxation')->where('assign_company', $company_code)->get();

        $typeoftaxation_dropdown = '';
        $typeoftaxation_dropdown .= '<option value="">Select Type Of Taxation</option>';
        foreach ($typeoftaxation_list as $row) {
            $typeoftaxation_dropdown .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation_code . ' - (' . $row->type_of_taxation . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'typeoftaxation_dropdown' => $typeoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headoftaxationtitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_typeoftaxationtitlebyid_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        $get_typetaxation_title = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        if ($get_typetaxation_title) {
            $typetaxation_title = $get_typetaxation_title[0]->type_of_taxation;
        } else {
            $typetaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'typetaxation_title' => $typetaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_fortaxsection(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_section_code = strtoupper($input['tax_section_code']);
        $tax_section = strtoupper($input['tax_section']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_section where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_section_code='" . $tax_section_code . "' and tax_section='" . $tax_section . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_section where tax_section_code='" . $tax_section_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_section where tax_section='" . $tax_section . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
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


    ///////////////   TAX NATURE   \\\\\\\\\\\\\\\\\\\\

    public function taxnatureCreate()
    {
        $data_acc = DB::table('acc_tax_nature')
            ->select('acc_tax_nature.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_tax_nature.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_nature.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_nature.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_tax_nature.status', 'Active')
            ->orderby('acc_tax_nature.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_nature.create', compact('data_acc'));
    }

    public function taxnatureList()
    {
        $data_acc = DB::table('acc_tax_nature')
            ->select('acc_tax_nature.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation', 'acc_type_of_taxation.type_of_taxation as type_of_taxation')
            ->join('acc_companies', 'acc_tax_nature.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_nature.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->join('acc_type_of_taxation', 'acc_tax_nature.type_of_taxation_code', '=', 'acc_type_of_taxation.type_of_taxation_code')
            ->where('acc_tax_nature.status', 'Active')
            ->orderby('acc_tax_nature.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_nature.index', compact('data_acc'));
    }

    public function taxnatureStore(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                'tax_nature_code' => 'required',
                'tax_nature' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                'tax_nature_code.required' => 'This Field is Required',
                'tax_nature.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTaxNature::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'type_of_taxation_code' => strtoupper($data['type_of_taxation_code']),
                'tax_nature_code' => strtoupper($data['tax_nature_code']),
                'tax_nature' => strtoupper($data['tax_nature']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/taxnature/create')->with('success', 'Record Added Successfully');
    }


    public function taxnatureEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_tax_nature')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_tax_nature.edit")->with(['data' => $data]);
    }


    public function taxnatureUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'type_of_taxation_code' => 'required',
                // 'tax_nature_code' => 'required',
                'tax_nature' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'type_of_taxation_code.required' => 'This Field is Required',
                //  'tax_nature_code.required'=>'This Field is Required',
                'tax_nature.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTaxNature::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $edit_data->type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        //  $edit_data->tax_nature_code=strtoupper($input['tax_nature_code']);
        $edit_data->tax_nature = strtoupper($input['tax_nature']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/taxnature/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }

        $typeoftaxation_list = DB::table('acc_type_of_taxation')->where('assign_company', $company_code)->get();

        $typeoftaxation_dropdown = '';
        $typeoftaxation_dropdown .= '<option value="">Select Type Of Taxation</option>';
        foreach ($typeoftaxation_list as $row) {
            $typeoftaxation_dropdown .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation_code . ' - (' . $row->type_of_taxation . ')</option>';
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'typeoftaxation_dropdown' => $typeoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headoftaxationtitlebyid_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_typeoftaxationtitlebyid_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        $get_typetaxation_title = DB::select("select * from acc_type_of_taxation where type_of_taxation_code='" . $type_of_taxation_code . "'");
        if ($get_typetaxation_title) {
            $typetaxation_title = $get_typetaxation_title[0]->type_of_taxation;
        } else {
            $typetaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'typetaxation_title' => $typetaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_fortaxnature(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $type_of_taxation_code = strtoupper($input['type_of_taxation_code']);
        $tax_nature_code = strtoupper($input['tax_nature_code']);
        $tax_nature = strtoupper($input['tax_nature']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_nature where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and type_of_taxation_code='" . $type_of_taxation_code . "' and tax_nature_code='" . $tax_nature_code . "' and tax_nature='" . $tax_nature . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_nature where tax_nature_code='" . $tax_nature_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_nature where tax_nature='" . $tax_nature . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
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

    ///////////////   TAX PAYER STATUS   \\\\\\\\\\\\\\\\\\\\

    public function taxpayerstatusCreate()
    {

        $data_acc = DB::table('acc_tax_payer_status')
            ->select('acc_tax_payer_status.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_tax_payer_status.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_payer_status.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_tax_payer_status.status', 'Active')
            ->orderby('acc_tax_payer_status.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_payer_status.create', compact('data_acc'));
    }

    public function taxpayerstatusList()
    {

        $data_acc = DB::table('acc_tax_payer_status')
            ->select('acc_tax_payer_status.*', 'acc_companies.company_name as company_name', 'acc_head_of_taxation.head_of_taxation as head_of_taxation')
            ->join('acc_companies', 'acc_tax_payer_status.assign_company', '=', 'acc_companies.company_code')
            ->join('acc_head_of_taxation', 'acc_tax_payer_status.head_of_taxation_code', '=', 'acc_head_of_taxation.head_of_taxation_code')
            ->where('acc_tax_payer_status.status', 'Active')
            ->orderby('acc_tax_payer_status.id', 'DESC')
            ->get();

        return view('accounts.finance.tax_management.create_tax_payer_status.index', compact('data_acc'));
    }


    public function taxpayerstatusStore(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                'tax_payer_status_code' => 'required',
                'tax_payer_status' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'tax_payer_status_code.required' => 'This Field is Required',
                'tax_payer_status.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();

        $save_data = CreateTaxPayerStatus::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'head_of_taxation_code' => strtoupper($data['head_of_taxation_code']),
                'tax_payer_status_code' => strtoupper($data['tax_payer_status_code']),
                'tax_payer_status' => strtoupper($data['tax_payer_status']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/acc/taxpayerstatus/create')->with('success', 'Record Added Successfully');
    }


    public function taxpayerstatusEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);
        $data = DB::table('acc_tax_payer_status')->select('*')->where('id', $id)->first();

        return view("accounts.finance.tax_management.create_tax_payer_status.edit")->with(['data' => $data]);
    }


    public function taxpayerstatusUpdate(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'head_of_taxation_code' => 'required',
                //    'tax_payer_status_code' => 'required'
                'tax_payer_status' => 'required'

            ],
            [
                'assign_company.required' => 'This Field is Required',
                'head_of_taxation_code.required' => 'This Field is Required',
                'tax_payer_status.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = CreateTaxPayerStatus::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        //    $edit_data->tax_payer_status_code=strtoupper($input['tax_payer_status_code']);
        $edit_data->tax_payer_status = strtoupper($input['tax_payer_status']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/taxpayerstatus/list')->with('success', 'Record Updated Successfully');
    }

    public function get_companytitlebyid_fortaxpayerstatus(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $tax_payer_status = strtoupper($input['tax_payer_status']);
        $tax_payer_status_code = strtoupper($input['tax_payer_status_code']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }
        $headoftaxation_list = DB::table('acc_head_of_taxation')->where('assign_company', $company_code)->get();

        $headoftaxation_dropdown = '';
        $headoftaxation_dropdown .= '<option value="">Select Head Of Taxation</option>';
        foreach ($headoftaxation_list as $row) {
            $headoftaxation_dropdown .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation_code . ' - (' . $row->head_of_taxation . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_payer_status where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and tax_payer_status='" . $tax_payer_status . "' and tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_payer_status where tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_payer_status where tax_payer_status='" . $tax_payer_status . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'company_title' => $company_title,
                'headoftaxation_dropdown' => $headoftaxation_dropdown,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function get_headoftaxationtitlebyid_fortaxpayerstatus(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $tax_payer_status = strtoupper($input['tax_payer_status']);
        $tax_payer_status_code = strtoupper($input['tax_payer_status_code']);
        $get_headtaxation_title = DB::select("select * from acc_head_of_taxation where head_of_taxation_code='" . $head_of_taxation_code . "'");
        if ($get_headtaxation_title) {
            $headtaxation_title = $get_headtaxation_title[0]->head_of_taxation;
        } else {
            $headtaxation_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_payer_status where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and tax_payer_status='" . $tax_payer_status . "' and tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_payer_status where tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_payer_status where tax_payer_status='" . $tax_payer_status . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'headtaxation_title' => $headtaxation_title,
                'duplicate_error' => $duplicate_error
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicate_fortaxpayerstatus(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $head_of_taxation_code = strtoupper($input['head_of_taxation_code']);
        $tax_payer_status = strtoupper($input['tax_payer_status']);
        $tax_payer_status_code = strtoupper($input['tax_payer_status_code']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_tax_payer_status where assign_company='" . $company_code . "' and head_of_taxation_code='" . $head_of_taxation_code . "' and tax_payer_status='" . $tax_payer_status . "' and tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_1 = DB::select("select * from acc_tax_payer_status where tax_payer_status_code='" . $tax_payer_status_code . "'");
        $check_duplicate_2 = DB::select("select * from acc_tax_payer_status where tax_payer_status='" . $tax_payer_status . "'");
        if ($check_duplicate || $check_duplicate_1 || $check_duplicate_2) {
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

    //WITHHOLDING TAX RATE

    public function withholdingtaxrateCreate()
    {

        $wtr_no = DB::table('acc_withholding_tax_rate')->max('id');
        if ($wtr_no == null) {
            $wtr_no = 1;
        } else {
            $wtr_no = $wtr_no + 1;
        }

        $wtr = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as acc_comp', 'wtr.company_code', '=', 'acc_comp.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->where('type', 'WTR')
            ->select(
                'wtr.*',
                'acc_comp.company_name as company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )->get();

        $r_comp_code = '';

        $companyList = DB::table('acc_companies')->get();

        $latestBudgetYear = DB::table('acc_financial_year')
            ->where('status', 'Active')
            ->orderByDesc('id')
            ->first();

        $headOfTaxation = DB::table('acc_head_of_taxation')
            ->select('head_of_taxation_code', 'head_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $typeOfTaxation = DB::table('acc_type_of_taxation')
            ->select('head_of_taxation_code', 'type_of_taxation_code', 'type_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
            ->select('company', 'sub_gl_acc_code', 'sub_gl_acc',)
            ->where('status', 'Active')
            ->where('gl_acc', 25013)
            ->get();

        $vendor_type = DB::table('acc_vendor_type')
            ->select('assign_company', 'vendor_type_code', 'vendor_type',)
            ->where('status', 'Active')
            ->get();

        $taxPayerStatus = DB::table('acc_tax_payer_status')
            ->select('assign_company', 'tax_payer_status_code', 'tax_payer_status')
            ->where('status', 'Active')
            ->get();

        $taxNature = DB::table('acc_tax_nature')
            ->select('assign_company', 'head_of_taxation_code', 'tax_nature_code', 'tax_nature')
            ->where('status', 'Active')
            ->get();

        $taxSection = DB::table('acc_tax_section')
            ->select('assign_company', 'head_of_taxation_code', 'tax_section_code', 'tax_section')
            ->where('status', 'Active')
            ->get();

        return view("accounts.finance.tax_management.create_withholding_tax_rate.create", compact('wtr_no', 'wtr', 'taxSection', 'taxNature', 'taxPayerStatus', 'vendor_type', 'sub_gl_accounts', 'companyList', 'r_comp_code', 'latestBudgetYear', 'typeOfTaxation', 'headOfTaxation'));
    }

    public function withholdingtaxrateInner(Request $request, $id)
    {
        $wtr = DB::table('acc_withholding_tr_detail as wtr_dtl')
            ->join('acc_sub_gl_accounts as acc_subglacc', 'wtr_dtl.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
            ->join('acc_vendor_type as acc_vt', 'wtr_dtl.vendor_type_code', '=', 'acc_vt.vendor_type_code')
            ->join('acc_tax_payer_status as acc_tps', 'wtr_dtl.tax_payer_status_code', '=', 'acc_tps.tax_payer_status_code')
            ->join('acc_tax_nature as acc_tn', 'wtr_dtl.tax_nature_code', '=', 'acc_tn.tax_nature_code')
            ->join('acc_tax_section as acc_ts', 'wtr_dtl.tax_section_code', '=', 'acc_ts.tax_section_code')
            ->where('acc_wtr_id', $id)
            ->select(
                'acc_subglacc.sub_gl_acc as sub_gl_acc_name',
                'acc_vt.vendor_type as vendor_type_name',
                'acc_tps.tax_payer_status as tax_payer_status_name',
                'acc_tn.tax_nature as tax_nature_name',
                'acc_ts.tax_section as tax_section_name',
                'wtr_dtl.id',
                'wtr_dtl.acc_wtr_id',
                'wtr_dtl.SUB_GL_ACC_CODE',
                'wtr_dtl.TAX_YEAR',
                'wtr_dtl.TAX_ITEM',
                'wtr_dtl.VENDOR_TYPE_CODE',
                'wtr_dtl.TAX_PAYER_STATUS_CODE',
                'wtr_dtl.TAX_NATURE_CODE',
                'wtr_dtl.TAX_SECTION_CODE',
                'wtr_dtl.TAX_CODE',
                'wtr_dtl.TAX_RATE',
                'wtr_dtl.CREATED_AT as wtr_dtl_CREATED_AT',
                'wtr_dtl.status AS wtr_dtl_status',
            )
            ->orderBy('wtr_dtl.id', 'DESC')
            ->get();


        // $wtr = DB::table('acc_withholding_tr_detail')->select('*')->where('acc_wtr_id', $id)->get();


        return view("accounts.finance.tax_management.create_withholding_tax_rate.inner")->with(['wtr' => $wtr]);
    }

    public function changeWTRStatus(Request $request)
    {
        $selectedValue = $request->input('selectedValue');
        $TaxId = $request->input('TaxId');

        // Update the status in the custom_plan table
        // $select_tax = DB::table('acc_withholding_tax_rate')->where('id', $TaxId)->first();

        // $status_update = DB::table('withholding_tax_rate')->where('id', $TaxId)->update(['status' => $selectedValue, 'updated_at' => Carbon::now()]);
        $status_update = DB::table('acc_withholding_tr_detail')->where('id', $TaxId)->update(['status' => $selectedValue, 'updated_at' => Carbon::now()]);

        return response()->json(['success' => true, 'data' => $status_update]);
    }

    public function withholdingtaxratePdf($id)
    {
        // $split = explode("'",$id )
        // $wtr = DB::table('acc_withholding_tax_rate as wtr')
        //     ->join('acc_budget_group_accounts as p', 'p.budget_group_acc_code', '=', 'wtr.group_acc_id')
        //     ->join('acc_vendor_profile as avp', 'avp.id', '=', 'wtr.vendor_id')
        //     ->join('acc_type_of_inventory as toi', 'toi.type_code', '=', 'wtr.inventory_type_code')
        //     ->join('acc_companies as ac', 'ac.company_code', '=', 'wtr.company_code')
        //     ->select('wtr.*', 'p.budget_group_acc', 'avp.owner_name', 'toi.type_name', 'ac.company_name')->where('wtr.id', $id)->get();


        $wtr = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as ac', 'ac.company_code', '=', 'wtr.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')


            ->select(
                'wtr.*',
                'ac.company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )
            ->where('wtr.id', $id)
            ->get();

        foreach ($wtr as $key => $item) {
            $items = DB::table('acc_withholding_tr_detail as wtrd')
                ->join('acc_sub_gl_accounts as acc_subglacc', 'wtrd.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
                ->join('acc_tax_section as acc_ts', 'wtrd.tax_section_code', '=', 'acc_ts.tax_section_code')
                ->join('acc_tax_nature as acc_tn', 'wtrd.tax_nature_code', '=', 'acc_tn.tax_nature_code')
                ->join('acc_tax_payer_status as acc_tps', 'wtrd.tax_payer_status_code', '=', 'acc_tps.tax_payer_status_code')
                ->join('acc_vendor_type as acc_vt', 'wtrd.vendor_type_code', '=', 'acc_vt.vendor_type_code')

                ->where('wtrd.acc_wtr_id', $item->id)->get();

            // Convert the $items collection to an array and assign it to a new property
            $wtr[$key]->items = $items->toArray();
        }

        $wtr[0]->emp_name = Auth::user()->emp_name;
        $wtr[0]->emp_id = Auth::user()->emp_id;

        $data = [
            'wtr' => $wtr[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.tax_management.create_withholding_tax_rate.withholding_tax_rate_pdf', $data)->setPaper('a4', 'landscape');

        return $pdf->download('withholding_tax_rate.pdf');
    }

    //     public function get_headoftaxation_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $headOfTaxation = DB::table('acc_head_of_taxation')
    //         ->select('head_of_taxation_code', 'head_of_taxation')
    //         ->where([
    //             ['assign_company', '=', $input['company_code']],
    //             ['status', '=', 'Active'],
    //         ])
    //         ->get();

    //         $dropdownOptions = '<option value="">Select Head Of Taxation</option>';
    //         foreach ($headOfTaxation as $row) {
    //             $dropdownOptions .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation . ' - (' . $row->head_of_taxation_code . ')</option>';
    //         }

    //         return response()->json([
    //             'head_of_taxation' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_typeoftaxation_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $typeOfTaxation = DB::table('acc_type_of_taxation')
    //             ->select('type_of_taxation_code', 'type_of_taxation')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Type Of Taxation</option>';
    //         foreach ($typeOfTaxation as $row) {
    //             $dropdownOptions .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation . ' - (' . $row->type_of_taxation_code . ')</option>';
    //         }

    //         return response()->json([
    //             'type_of_taxation' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_subglaccfortax_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $subGlacc = DB::table('acc_sub_gl_accounts')
    //             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
    //             ->where([
    //                 ['company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->where(function ($query) {
    //                 $query->where('gl_acc', 25013);
    //             })
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Sub GL Accounts</option>';
    //         foreach ($subGlacc as $row) {
    //             $dropdownOptions .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
    //         }

    //         return response()->json([
    //             'sub_gl_acc' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_vendortype_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $vendorType = DB::table('acc_vendor_type')
    //             ->select('vendor_type_code', 'vendor_type')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Vendor Type</option>';
    //         foreach ($vendorType as $row) {
    //             $dropdownOptions .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
    //         }

    //         return response()->json([
    //             'vendor_type' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxpayerstatus_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $taxPayerStatus = DB::table('acc_tax_payer_status')
    //             ->select('tax_payer_status_code', 'tax_payer_status')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Payer Status</option>';
    //         foreach ($taxPayerStatus as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_payer_status' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxnature_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $TaxNature = DB::table('acc_tax_nature')
    //             ->select('tax_nature_code', 'tax_nature')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Nature</option>';
    //         foreach ($TaxNature as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_nature' => $dropdownOptions
    //         ]);
    //     }

    //     public function get_taxsection_dropdown(Request $request)
    //     {
    //         $input = $request->all();

    //         $TaxSection = DB::table('acc_tax_section')
    //             ->select('tax_section_code', 'tax_section')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //         $dropdownOptions = '<option value="">Select Tax Section</option>';
    //         foreach ($TaxSection as $row) {
    //             $dropdownOptions .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
    //         }

    //         return response()->json([
    //             'tax_section' => $dropdownOptions
    //         ]);
    //     }


    //     public function withholdingtaxrate_appendrow(Request $request)
    //     {
    //         $add = '';
    //         $randnumber = rand() . time();
    //         $input = $request->all();

    //         $subglacc_dropdown = '<option value="">Select Sub GL Accounts</option>';
    //         $vendortype_dropdown = '<option value="">Select Vendor Type</option>';
    //         $atl_dropdown = '<option value="">Select Tax Payer Status</option>';
    //         $tn_dropdown = '<option value="">Select Tax Nature</option>';
    //         $ts_dropdown = '<option value="">Select Tax Section</option>';

    //         if (isset($input['company_code'])) {

    //             $subGlacc = DB::table('acc_sub_gl_accounts')
    //             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
    //             ->where([
    //                 ['company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->where(function ($query) {
    //                 $query->where('gl_acc', 25013);
    //             })
    //             ->get();


    //             foreach ($subGlacc as $row) {
    //                 $subglacc_dropdown .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
    //             }


    //             $vendorType = DB::table('acc_vendor_type')
    //             ->select('vendor_type_code', 'vendor_type')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($vendorType as $row) {
    //                 $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
    //             }

    //             $taxPayerStatus = DB::table('acc_tax_payer_status')
    //             ->select('tax_payer_status_code', 'tax_payer_status')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($taxPayerStatus as $row) {
    //                 $atl_dropdown .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
    //             }

    //         }

    //         if (isset($input['company_code']) && ($input['head_of_taxation'])) {
    //             $TaxNature = DB::table('acc_tax_nature')
    //             ->select('tax_nature_code', 'tax_nature')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($TaxNature as $row) {
    //                 $tn_dropdown .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
    //             }

    //             $TaxSection = DB::table('acc_tax_section')
    //             ->select('tax_section_code', 'tax_section')
    //             ->where([
    //                 ['assign_company', '=', $input['company_code']],
    //                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
    //                 ['status', '=', 'Active'],
    //             ])
    //             ->get();

    //             foreach ($TaxSection as $row) {
    //                 $ts_dropdown .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
    //             }
    //         }

    //         // $latestTaxId = DB::table('acc_withholding_tax_rate_detail')->max('tax_id') + 1;

    //         $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
    //         ->orderByDesc('id', 'desc')
    //         ->first();


    //         $add .= '<tr>';
    //         $add .= '<td style="text-align:center;padding: 18px;">';
    //         $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
    //         $add .= '</td>';
    //         // $add .= '<td align="center">';
    //         // $add .= '<input type="number" name="tax[' . $randnumber . '][tax_id]" style="min-width: 124px" placeholder="Tax ID" class="form-control" >';
    //         // $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 sub_gl_listing" id="sub_gl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][sub_gl_acc_code]">';
    //         $add .= $subglacc_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" placeholder="Tax Year" class="expened-text" name="tax[' . $randnumber . '][tax_year]" value="' . $latestBudgetYear->financial_year_code . '" readonly>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_item]" placeholder="Tax Item" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 vt_listing" id="vt_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][vendor_type_code]">';
    //         $add .= $vendortype_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 atl_listing" id="atl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_payer_status_code]">';
    //         $add .= $atl_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 tax_nature_listing" id="tn_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_nature]">';
    //         $add .= $tn_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<select class="form-select custom-select select2 tax_section_listing" id="ts_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_section_code]">';
    //         $add .= $ts_dropdown;
    //         $add .= '</select>';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_code]" placeholder="Tax Code" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '<td align="center">';
    //         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_rate]" placeholder="Tax Rate" class="expened-text">';
    //         $add .= '</td>';
    //         $add .= '</tr>';
    // // dd($add);
    //         return response()->json([
    //             'append_row' => $add,
    //             'randnumber' => $randnumber,
    //             // 'latestTaxId' => $latestTaxId,
    //             'random_number' => rand() // Generating a random number
    //         ]);
    //     }

    public function submitwithholdingtaxrate(Request $request)
    {
        $rules = [];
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

        $userprofile = $request->session()->get('userinfo');
        $currentDateTime = now()->format('d-M-y h.i.s.u A');

        $formData = [
            'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
            'company_code' => $request->input('company_code') ?: null,
            'head_of_taxation_code' => $request->input('head_of_taxation_code') ?: null,
            'type_of_taxation_code' => $request->input('type_of_taxation_code') ?: null,
            'type' => 'WTR',
            'created_at' => $currentDateTime,
            'updated_at' => $currentDateTime,
            'created_by' => $userprofile->emp_id,
            'updated_by' => $userprofile->emp_id,
        ];

        $taxId_old = DB::table('withholding_tax_rate')->max('WITHHOLDING_TAX_ID') + 1;
        $taxId_new = DB::table('ACC_WITHHOLDING_TR_DETAIL')->max('TAX_ID');
        $taxId = $taxId_new !== null ? $taxId_new + 1 : 1;

        try {
            DB::beginTransaction();

            if ($request->has('tax') && is_array($request->tax)) {

                $insertedId = DB::table('acc_withholding_tax_rate')->insertGetId($formData);
                // Checking if 'tax_year' is not empty
                $filteredTax = array_filter($request->tax, function ($row) {
                    return !empty($row['tax_year']) && count(array_filter($row)) > 1;
                });

                foreach ($filteredTax as $index => $row) {

                    $row['withholding_tax_id'] = $taxId_old++;

                    $oldGlId1 = DB::table('acc_sub_gl_accounts')
                        ->where('sub_gl_acc_code', $row['sub_gl_acc_code'])
                        ->value('old_gl_id1');

                    $taxNature = DB::table('acc_tax_nature')
                        ->where('tax_nature_code', $row['tax_nature_code'])
                        ->value('tax_nature');

                    if ($oldGlId1 !== null) {
                        $tableData = [
                            'acc_wtr_id' => $insertedId,
                            'withholding_tax_id' => $row['withholding_tax_id'],
                            'detail_account_id' => $oldGlId1,
                            'tax_year' => $row['tax_year'],
                            'tax_payment_category' => $row['tax_item'],
                            'vendor_type_code' => $row['vendor_type_code'],
                            'atl_status_code' => $row['tax_payer_status_code'],
                            'tax_payment_nature' => $taxNature,
                            'tax_section' => $row['tax_section_code'],
                            'tax_code' => $row['tax_code'],
                            'tax_rate' => $row['tax_rate'],
                            'status' => 'Active'
                        ];
                    } else {

                        throw new \Exception('old_gl_id1 not found for sub_gl_acc_code: ' . $row['sub_gl_acc_code']);
                    }

                    $insertedTableData = DB::table('withholding_tax_rate')->insert($tableData);

                    if (!$insertedTableData) {
                        throw new \Exception('Failed to insert data into withholding_tax_rate ' . ($index + 1));
                    }

                    $row['tax_id'] = $taxId++;
                    $tableData2 = [
                        'acc_wtr_id' => $insertedId,
                        'old_wtr_id' => $row['withholding_tax_id'],
                        'sub_gl_acc_code' => $row['sub_gl_acc_code'],
                        'tax_year' => $row['tax_year'],
                        'tax_item' => $row['tax_item'],
                        'vendor_type_code' => $row['vendor_type_code'],
                        'tax_payer_status_code' => $row['tax_payer_status_code'],
                        'tax_nature_code' => $row['tax_nature_code'],
                        'tax_section_code' => $row['tax_section_code'],
                        'tax_code' => $row['tax_code'],
                        'tax_rate' => $row['tax_rate'],
                        'status' => 'Active',
                        'tax_id' => $row['tax_id'],
                        'created_at' => $currentDateTime,
                        'updated_at' => $currentDateTime
                    ];

                    $insertedTableData_2 = DB::table('ACC_WITHHOLDING_TR_DETAIL')->insert($tableData2);
                    if (!$insertedTableData_2) {
                        throw new \Exception('Failed to insert data into ACC_WITHHOLDING_TR_DETAIL' . ($index + 1));
                    }
                }
            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Withholding Tax Rate Created'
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

     $taxPayerStatus = DB::table('acc_tax_payer_status')
     ->select('assign_company','tax_payer_status_code', 'tax_payer_status')
     ->where('status', 'Active')
     ->get();

     $taxNature = DB::table('acc_tax_nature')
     ->select('assign_company','head_of_taxation_code','tax_nature_code', 'tax_nature')
     ->where('status', 'Active')
     ->get();

     $taxSection = DB::table('acc_tax_section')
     ->select('assign_company','head_of_taxation_code','tax_section_code', 'tax_section')
     ->where('status', 'Active')
     ->get();


     // dd($taxSection);

     return view("accounts.finance.tax_management.create_withholding_tax_rate.create", compact('taxSection','taxNature','taxPayerStatus','vendor_type','sub_gl_accounts','companyList', 'r_comp_code', 'latestBudgetYear','typeOfTaxation','headOfTaxation'));
 }




//     public function get_headoftaxation_dropdown(Request $request)
//     {
//         $input = $request->all();


//         $headOfTaxation = DB::table('acc_head_of_taxation')
//         ->select('head_of_taxation_code', 'head_of_taxation')
//         ->where([
//             ['assign_company', '=', $input['company_code']],
//             ['status', '=', 'Active'],
//         ])
//         ->get();


//         $dropdownOptions = '<option value="">Select Head Of Taxation</option>';
//         foreach ($headOfTaxation as $row) {
//             $dropdownOptions .= '<option value="' . $row->head_of_taxation_code . '">' . $row->head_of_taxation . ' - (' . $row->head_of_taxation_code . ')</option>';
//         }

//         return response()->json([
//             'head_of_taxation' => $dropdownOptions
//         ]);
//     }

//     public function get_typeoftaxation_dropdown(Request $request)
//     {
//         $input = $request->all();

//         $typeOfTaxation = DB::table('acc_type_of_taxation')
//             ->select('type_of_taxation_code', 'type_of_taxation')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//         $dropdownOptions = '<option value="">Select Type Of Taxation</option>';
//         foreach ($typeOfTaxation as $row) {
//             $dropdownOptions .= '<option value="' . $row->type_of_taxation_code . '">' . $row->type_of_taxation . ' - (' . $row->type_of_taxation_code . ')</option>';
//         }

//         return response()->json([
//             'type_of_taxation' => $dropdownOptions
//         ]);
//     }

//     public function get_subglaccfortax_dropdown(Request $request)
//     {
//         $input = $request->all();

//         $subGlacc = DB::table('acc_sub_gl_accounts')
//             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
//             ->where([
//                 ['company', '=', $input['company_code']],
//                 ['status', '=', 'Active'],
//             ])
//             ->where(function ($query) {
//                 $query->where('gl_acc', 25013);
//             })
//             ->get();

//         $dropdownOptions = '<option value="">Select Sub GL Accounts</option>';
//         foreach ($subGlacc as $row) {
//             $dropdownOptions .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
//         }

//         return response()->json([
//             'sub_gl_acc' => $dropdownOptions
//         ]);
//     }

//     public function get_vendortype_dropdown(Request $request)
//     {
//         $input = $request->all();

//         $vendorType = DB::table('acc_vendor_type')
//             ->select('vendor_type_code', 'vendor_type')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//         $dropdownOptions = '<option value="">Select Vendor Type</option>';
//         foreach ($vendorType as $row) {
//             $dropdownOptions .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
//         }

//         return response()->json([
//             'vendor_type' => $dropdownOptions
//         ]);
//     }

//     public function get_taxpayerstatus_dropdown(Request $request)
//     {
//         $input = $request->all();

//         $taxPayerStatus = DB::table('acc_tax_payer_status')
//             ->select('tax_payer_status_code', 'tax_payer_status')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//         $dropdownOptions = '<option value="">Select Tax Payer Status</option>';
//         foreach ($taxPayerStatus as $row) {
//             $dropdownOptions .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
//         }

//         return response()->json([
//             'tax_payer_status' => $dropdownOptions
//         ]);
//     }

//     public function get_taxnature_dropdown(Request $request)
//     {
//         $input = $request->all();

//         $TaxNature = DB::table('acc_tax_nature')
//             ->select('tax_nature_code', 'tax_nature')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//         $dropdownOptions = '<option value="">Select Tax Nature</option>';
//         foreach ($TaxNature as $row) {
//             $dropdownOptions .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
//         }

//         return response()->json([
//             'tax_nature' => $dropdownOptions
//         ]);
//     }

//     public function get_taxsection_dropdown(Request $request)
//     {
//         $input = $request->all();

//         $TaxSection = DB::table('acc_tax_section')
//             ->select('tax_section_code', 'tax_section')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//         $dropdownOptions = '<option value="">Select Tax Section</option>';
//         foreach ($TaxSection as $row) {
//             $dropdownOptions .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
//         }

//         return response()->json([
//             'tax_section' => $dropdownOptions
//         ]);
//     }


//     public function withholdingtaxrate_appendrow(Request $request)
//     {
//         $add = '';
//         $randnumber = rand() . time();
//         $input = $request->all();

//         $subglacc_dropdown = '<option value="">Select Sub GL Accounts</option>';
//         $vendortype_dropdown = '<option value="">Select Vendor Type</option>';
//         $atl_dropdown = '<option value="">Select Tax Payer Status</option>';
//         $tn_dropdown = '<option value="">Select Tax Nature</option>';
//         $ts_dropdown = '<option value="">Select Tax Section</option>';

//         if (isset($input['company_code'])) {

//             $subGlacc = DB::table('acc_sub_gl_accounts')
//             ->select('sub_gl_acc_code', 'sub_gl_acc','old_gl_id1')
//             ->where([
//                 ['company', '=', $input['company_code']],
//                 ['status', '=', 'Active'],
//             ])
//             ->where(function ($query) {
//                 $query->where('gl_acc', 25013);
//             })
//             ->get();


//             foreach ($subGlacc as $row) {
//                 $subglacc_dropdown .= '<option value="' . $row->old_gl_id1 . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
//             }


//             $vendorType = DB::table('acc_vendor_type')
//             ->select('vendor_type_code', 'vendor_type')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//             foreach ($vendorType as $row) {
//                 $vendortype_dropdown .= '<option value="' . $row->vendor_type_code . '">' . $row->vendor_type . ' - (' . $row->vendor_type_code . ')</option>';
//             }

//             $taxPayerStatus = DB::table('acc_tax_payer_status')
//             ->select('tax_payer_status_code', 'tax_payer_status')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//             foreach ($taxPayerStatus as $row) {
//                 $atl_dropdown .= '<option value="' . $row->tax_payer_status_code . '">' . $row->tax_payer_status . ' - (' . $row->tax_payer_status_code . ')</option>';
//             }

//         }

//         if (isset($input['company_code']) && ($input['head_of_taxation'])) {
//             $TaxNature = DB::table('acc_tax_nature')
//             ->select('tax_nature_code', 'tax_nature')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//             foreach ($TaxNature as $row) {
//                 $tn_dropdown .= '<option value="' . $row->tax_nature . '">' . $row->tax_nature . ' - (' . $row->tax_nature_code . ')</option>';
//             }

//             $TaxSection = DB::table('acc_tax_section')
//             ->select('tax_section_code', 'tax_section')
//             ->where([
//                 ['assign_company', '=', $input['company_code']],
//                 ['head_of_taxation_code', '=', $input['head_of_taxation']],
//                 ['status', '=', 'Active'],
//             ])
//             ->get();

//             foreach ($TaxSection as $row) {
//                 $ts_dropdown .= '<option value="' . $row->tax_section_code . '">' . $row->tax_section . ' - (' . $row->tax_section_code . ')</option>';
//             }
//         }

//         // $latestTaxId = DB::table('acc_withholding_tax_rate_detail')->max('tax_id') + 1;

//         $latestBudgetYear = DB::table('acc_financial_year')->where('status', 'Active')
//         ->orderByDesc('id', 'desc')
//         ->first();


//         $add .= '<tr>';
//         $add .= '<td style="text-align:center;padding: 18px;">';
//         $add .= '<input type="checkbox" class="deleteRowbyCheckbox">';
//         $add .= '</td>';
//         // $add .= '<td align="center">';
//         // $add .= '<input type="number" name="tax[' . $randnumber . '][tax_id]" style="min-width: 124px" placeholder="Tax ID" class="form-control" >';
//         // $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<select class="form-select custom-select select2 sub_gl_listing" id="sub_gl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][sub_gl_acc_code]">';
//         $add .= $subglacc_dropdown;
//         $add .= '</select>';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<input type="text" placeholder="Tax Year" class="expened-text" name="tax[' . $randnumber . '][tax_year]" value="' . $latestBudgetYear->financial_year_code . '" readonly>';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_item]" placeholder="Tax Item" class="expened-text">';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<select class="form-select custom-select select2 vt_listing" id="vt_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][vendor_type_code]">';
//         $add .= $vendortype_dropdown;
//         $add .= '</select>';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<select class="form-select custom-select select2 atl_listing" id="atl_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_payer_status_code]">';
//         $add .= $atl_dropdown;
//         $add .= '</select>';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<select class="form-select custom-select select2 tax_nature_listing" id="tn_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_nature]">';
//         $add .= $tn_dropdown;
//         $add .= '</select>';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<select class="form-select custom-select select2 tax_section_listing" id="ts_code' . $randnumber . '" style="text-align:center;" name="tax[' . $randnumber . '][tax_section_code]">';
//         $add .= $ts_dropdown;
//         $add .= '</select>';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_code]" placeholder="Tax Code" class="expened-text">';
//         $add .= '</td>';
//         $add .= '<td align="center">';
//         $add .= '<input type="text" name="tax[' . $randnumber . '][tax_rate]" placeholder="Tax Rate" class="expened-text">';
//         $add .= '</td>';
//         $add .= '</tr>';
// // dd($add);
//         return response()->json([
//             'append_row' => $add,
//             'randnumber' => $randnumber,
//             // 'latestTaxId' => $latestTaxId,
//             'random_number' => rand() // Generating a random number
//         ]);
//     }


//  public function submitwithholdingtaxrate(Request $request)
//  {
//      // dd($request->all());
//      $rules = [];

//      $customMessages = [];

//      $validator = Validator::make($request->all(), $rules, $customMessages);

//      if ($validator->fails()) {
//          $errors = $validator->errors();
//          $rowErrors = [];

//          foreach ($errors->keys() as $key) {
//              $row = explode('.', $key);
//              $rowIndex = count($row) > 1 ? $row[1] + 1 : null;
//              $rowErrors[$key] = str_replace(':row', $rowIndex, $errors->first($key));
//          }

//          return redirect()->back()->withErrors($rowErrors)->withInput();
//      }

//      $userprofile = $request->session()->get('userinfo');
//      $currentDateTime = now()->format('d-M-y h.i.s.u A');
//      // dd($currentDateTime);
//      $formData = [
//          'posting_date' => $request->input('posting_date') ? Carbon::parse($request->input('posting_date'))->format('Y-m-d') : null,
//          'company_code' => $request->input('company_code') ?: null,
//          'head_of_taxation_code' => $request->input('head_of_taxation_code') ?: null,
//          'type_of_taxation_code' => $request->input('type_of_taxation_code') ?: null,
//          'created_at' => $currentDateTime,
//          'updated_at' => $currentDateTime,
//          'created_by' => $userprofile->emp_id,
//          'updated_by' => $userprofile->emp_id,
//      ];

//      $taxId_old = DB::table('withholding_tax_rate')->max('WITHHOLDING_TAX_ID') + 1;
//      $taxId_new = DB::table('ACC_WITHHOLDING_TR_DETAIL')->max('TAX_ID');
//      $taxId = $taxId_new !== null ? $taxId_new + 1 : 1;

//      try {
//          DB::beginTransaction();

//          if ($request->has('tax') && is_array($request->tax)) {

//              $insertedId = DB::table('acc_withholding_tax_rate')->insertGetId($formData);
//               // Checking if 'tax_year' is not empty
//              $filteredTax = array_filter($request->tax, function($row) {
//                  return !empty($row['tax_year']) && count(array_filter($row)) > 1;
//              });

//              foreach ($filteredTax as $index => $row) {

//                  $row['withholding_tax_id'] = $taxId_old++;

//                  $oldGlId1 = DB::table('acc_sub_gl_accounts')
//                  ->where('sub_gl_acc_code', $row['sub_gl_acc_code'])
//                  ->value('old_gl_id1');

//                  $taxNature = DB::table('acc_tax_nature')
//                  ->where('tax_nature_code', $row['tax_nature_code'])
//                  ->value('tax_nature');

//                  if ($oldGlId1 !== null) {
//                      $tableData = [
//                          'acc_wtr_id' => $insertedId,
//                          'withholding_tax_id' => $row['withholding_tax_id'],
//                          'detail_account_id' => $oldGlId1,
//                          'tax_year' => $row['tax_year'],
//                          'tax_payment_category' => $row['tax_item'],
//                          'vendor_type_code' => $row['vendor_type_code'],
//                          'atl_status_code' => $row['tax_payer_status_code'],
//                          'tax_payment_nature' => $taxNature,
//                          'tax_section' => $row['tax_section_code'],
//                          'tax_code' => $row['tax_code'],
//                          'tax_rate' => $row['tax_rate'],
//                          'status' => 'Active'
//                      ];

//                  } else {

//                      throw new \Exception('old_gl_id1 not found for sub_gl_acc_code: ' . $row['sub_gl_acc_code']);
//                  }

//                  $insertedTableData = DB::table('withholding_tax_rate')->insert($tableData);

//                  if (!$insertedTableData) {
//                      throw new \Exception('Failed to insert data into withholding_tax_rate ' . ($index + 1));
//                  }

//                  $row['tax_id'] = $taxId++;
//                  $tableData2 = [
//                      'acc_wtr_id' => $insertedId,
//                      'old_wtr_id' => $row['withholding_tax_id'],
//                      'sub_gl_acc_code' => $row['sub_gl_acc_code'],
//                      'tax_year' => $row['tax_year'],
//                      'tax_item' => $row['tax_item'],
//                      'vendor_type_code' => $row['vendor_type_code'],
//                      'tax_payer_status_code' => $row['tax_payer_status_code'],
//                      'tax_nature_code' => $row['tax_nature_code'],
//                      'head_of_tax_section' => $row['head_of_tax_section'],
//                      'tax_section_code' => $row['tax_section_code'],
//                      'tax_code' => $row['tax_code'],
//                      'tax_rate' => $row['tax_rate'],
//                      'status' => 'Active',
//                      'tax_id' => $row['tax_id'],
//                      'created_at' => $currentDateTime,
//                      'updated_at' => $currentDateTime
//                  ];


//                  $insertedTableData_2 = DB::table('ACC_WITHHOLDING_TR_DETAIL')->insert($tableData2);
//                  if (!$insertedTableData_2) {
//                      throw new \Exception('Failed to insert data into ACC_WITHHOLDING_TR_DETAIL'. ($index + 1));
//                  }

//              }

//          }

//          DB::commit();
//          return redirect()->back()->with('success', 'Withholding Tax Rate is Saved Successfully!');
//      } catch (\Exception $e) {
//          report($e);
//          DB::rollBack();
//          return redirect()->back()->withErrors(['error' => $e->getMessage()]);
//      }

//     }

    //ASSIGN WITHHOLDING TAX RATE TO SUD GL ACCOUNT

    public function assignwithholdingtaxratetosubglaccCreate()
    {
        $r_comp_code = '';

        $companyList = DB::table('acc_companies')->get();

        $exp_id = DB::table('acc_withholding_tax_rate')->max('id');

        //  dd($exp_id);
        if ($exp_id == null) {
            $exp_id = 1;
        } else {
            $exp_id = $exp_id + 1;
        }


        $latestBudgetYear = DB::table('acc_financial_year')
            ->select('company_code', 'financial_year_code', 'financial_year')
            ->where('status', 'Active')
            ->orderByDesc('id')
            ->get();

        $headOfTaxation = DB::table('acc_head_of_taxation')
            ->select('head_of_taxation_code', 'head_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $typeOfTaxation = DB::table('acc_type_of_taxation')
            ->select('head_of_taxation_code', 'type_of_taxation_code', 'type_of_taxation', 'assign_company')
            ->where('status', 'Active')
            ->get();

        $sub_gl_accounts = DB::table('acc_sub_gl_accounts')
            ->select('company', 'sub_gl_acc_code', 'sub_gl_acc', )
            ->where('status', 'Active')
//            ->where('head_acc_type', 501)
            ->orderBy('id', 'ASC')
            ->get();

        $taxSection = DB::table('acc_tax_section')
            ->select('assign_company', 'head_of_taxation_code', 'type_of_taxation_code', 'tax_section_code', 'tax_section')
            ->where('status', 'Active')
            ->get();

        $taxRate = DB::table('acc_withholding_tr_detail')
            ->select('tax_section_code', 'tax_code', 'tax_rate', 'status')
            ->where('status', 'Active')
            ->get();

        $expWtrListing = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as acc_comp', 'wtr.company_code', '=', 'acc_comp.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->where('wtr.type', 'Expense')
            ->select(
                'wtr.*',
                'acc_comp.company_name as company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )
            ->orderBy('wtr.id', 'DESC')
            ->get();

        //  dd($expWtrListing);

        return view("accounts.finance.tax_management.assign_withholding_tax_rate_to_sub_gl_account.create", compact('exp_id', 'expWtrListing', 'taxRate', 'taxSection', 'sub_gl_accounts', 'companyList', 'r_comp_code', 'latestBudgetYear', 'typeOfTaxation', 'headOfTaxation'));
    }

    public function assignwithholdingtaxratetosubglaccInner(Request $request, $id)
    {
        $expWtrDtlListing = DB::table('acc_withholding_tr_detail as wtr_dtl')
            ->join('acc_sub_gl_accounts as acc_subglacc', 'wtr_dtl.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
            ->join('acc_tax_section as acc_ts', 'wtr_dtl.tax_section_code', '=', 'acc_ts.tax_section_code')
            ->where('acc_wtr_id', $id)
            ->select(
                'acc_subglacc.sub_gl_acc as sub_gl_acc_name',
                'acc_ts.tax_section as tax_section_name',
                'wtr_dtl.id',
                'wtr_dtl.acc_wtr_id',
                'wtr_dtl.SUB_GL_ACC_CODE',
                'wtr_dtl.TAX_YEAR',
                'wtr_dtl.TAX_SECTION_CODE',
                'wtr_dtl.TAX_CODE',
                'wtr_dtl.TAX_RATE',
                'wtr_dtl.CREATED_AT as wtr_dtl_CREATED_AT',
                'wtr_dtl.status AS wtr_dtl_status',
            )
            ->orderBy('wtr_dtl.id', 'DESC')
            ->get();

        //  dd($expWtrDtlListing);

        return view("accounts.finance.tax_management.assign_withholding_tax_rate_to_sub_gl_account.inner")->with(['expWtrDtlListing' => $expWtrDtlListing]);
    }

    public function changeassignWTRtoSubglaccStatus(Request $request)
    {
        $selectedValue = $request->input('selectedValue');
        $TaxId = $request->input('TaxId');

        // Update the status in the custom_plan table
        // $select_tax = DB::table('acc_withholding_tax_rate')->where('id', $TaxId)->first();

        $status_update = DB::table('acc_withholding_tr_detail')->where('id', $TaxId)->update(['status' => $selectedValue]);

        return response()->json(['success' => true, 'data' => $status_update]);
    }

    public function assignwithholdingtaxratetosubglaccPdf($id)
    {
// dd($id);
        $expWtr = DB::table('acc_withholding_tax_rate as wtr')
            ->join('acc_companies as acc_comp', 'wtr.company_code', '=', 'acc_comp.company_code')
            ->join('acc_head_of_taxation as acc_hot', 'wtr.head_of_taxation_code', '=', 'acc_hot.head_of_taxation_code')
            ->join('acc_type_of_taxation as acc_tot', 'wtr.type_of_taxation_code', '=', 'acc_tot.type_of_taxation_code')
            ->where('wtr.id', $id)
            ->select(
                'wtr.*',
                'acc_comp.company_name as company_name',
                'acc_hot.head_of_taxation as head_of_taxation_name',
                'acc_tot.type_of_taxation as type_of_taxation_name',
            )->get();
        // dd($expWtr);


        foreach ($expWtr as $key => $item) {
            $items = DB::table('acc_withholding_tr_detail as wtr_dtl')
                ->join('acc_sub_gl_accounts as acc_subglacc', 'wtr_dtl.sub_gl_acc_code', '=', 'acc_subglacc.sub_gl_acc_code')
                ->join('acc_tax_section as acc_ts', 'wtr_dtl.tax_section_code', '=', 'acc_ts.tax_section_code')
                ->select(
                    'acc_subglacc.sub_gl_acc as sub_gl_acc_name',
                    'acc_ts.tax_section as tax_section_name',
                    'wtr_dtl.id',
                    'wtr_dtl.acc_wtr_id',
                    'wtr_dtl.SUB_GL_ACC_CODE',
                    'wtr_dtl.TAX_YEAR',
                    'wtr_dtl.TAX_SECTION_CODE',
                    'wtr_dtl.TAX_CODE',
                    'wtr_dtl.TAX_RATE',
                    'wtr_dtl.CREATED_AT as wtr_dtl_CREATED_AT',
                    'wtr_dtl.status AS wtr_dtl_status',
                )->where('wtr_dtl.acc_wtr_id', $item->id)->get();

            $expWtr[$key]->items = $items->toArray();
        }

        $expWtr[0]->emp_name = Auth::user()->emp_name;
        $expWtr[0]->emp_id = Auth::user()->emp_id;
        // dd($expWtr);

        $data = [
            'expWtr' => $expWtr[0]
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('accounts.finance.tax_management.assign_withholding_tax_rate_to_sub_gl_account.pdf', $data)->setPaper('a4', 'potrait');

        return $pdf->download('assign-wtr-to-subglacc.pdf');
    }



    public function submitassignwithholdingtaxratetosubglacc(Request $request)
    {
        //  dd($request->all());
        $rules = [];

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

        $userprofile = $request->session()->get('userinfo');
        // dd($currentDateTime);
        $formData = [
            'company_code' => $request->input('company_code') ?: null,
            'head_of_taxation_code' => $request->input('head_of_taxation_code') ?: null,
            'type_of_taxation_code' => $request->input('type_of_taxation_code') ?: null,
            'type' => 'Expense',
            'created_at' => Carbon::now(),
            'created_by' => $userprofile->emp_id
        ];

//                            dd($filteredTax);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        try {
            DB::beginTransaction();

            if ($request->has('tax') && is_array($request->tax)) {

                $insertedId = DB::table('acc_withholding_tax_rate')->insertGetId($formData);

                $filteredTax = array_filter($request->tax, function ($row) {
                    return !empty ($row['status']) && count(array_filter($row)) > 1;
                });

                foreach ($filteredTax as $index => $row) {

                    // $row['tax_id'] = $taxId++;
                    $tableData2 = [
                        'acc_wtr_id' => $insertedId,
                        'sub_gl_acc_code' => $row['sub_gl_acc_code'],
                        'tax_year' => $request->input('tax_year') ?: null,
                        'tax_section_code' => $row['tax_section_code'],
                        'tax_code' => $row['tax_code'],
                        'tax_rate' => $row['tax_rate'],
                        'status' => $row['status'],
                        'created_at' => Carbon::now()
                    ];

                    $insertedTableData_2 = DB::table('ACC_WITHHOLDING_TR_DETAIL')->insert($tableData2);
                    if (!$insertedTableData_2) {
                        throw new \Exception('Failed to insert data into ACC_WITHHOLDING_TR_DETAIL' . ($index + 1));
                    }

                }

            }

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Assign WTR To Sub GL Accounts is Saved Successfully!'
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

}

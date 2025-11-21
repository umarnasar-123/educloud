<?php

namespace App\Http\Controllers\Accounts\Utility;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use App\Imports\AccountBankStatementImport;
use App\Models\Accounts\Finance\UtilityHead;
use App\Models\Accounts\Finance\UtilityType;
use App\Imports\UtilityFinancialAdviceImport;
use App\Models\Accounts\Finance\AccountBanks;
use App\Models\Accounts\Finance\UtilityGroup;
use App\Models\Accounts\Finance\AssignConsumerNo;
use App\Models\Accounts\Finance\AssignItemVendorAcc;
use App\Models\Accounts\Finance\AssignConsumerNoCost;
use App\Models\Accounts\Finance\UtilityFinancialAdvice;
use PDF;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class UtilityController extends Controller
{

    //*************************************** Create Utility Head Start ***************************************//

    public function u_headList()
    {
        $data_list = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.utility_m_s.hou.utilityList', compact('data_list'));
    }


    public function u_headForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $data_list = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.utility_m_s.hou.utilityForm', compact('data_list', 'companies'));
    }

    public function getcompanytitlebyid_u_head(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['company_code']);
        $u_m_code = strtoupper($input['check_u_head_code']);
        $u_m_title = strtoupper($input['check_u_h_code_title']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $check_duplicate = DB::select("select * from um_utility_head where assign_company='" . $company_code . "' and hou_code='" . $u_m_code . "' or hou_title='" . $u_m_title . "'");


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

    public function checkduplicatedata_u_head(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['company_code']);
        $u_m_code = strtoupper($input['check_u_head_code']);
        $u_m_title = strtoupper($input['check_u_h_code_title']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from um_utility_head where assign_company='" . $company_code . "' and hou_title='" . $u_m_title . "' or hou_code='" . $u_m_code . "'");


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

    public function u_headSubmit(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'u_head_code' => 'required',
                'u_head_title' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'u_head_code.required' => 'This Field is Required',
                'u_head_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = UtilityHead::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'hou_code' => strtoupper($data['u_head_code']),
                'hou_title' => strtoupper($data['u_head_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/utility/head/code')->with('success', 'Record Added Successfully');
    }


    //*************************************** Create Utility Type Start ***************************************//


    public function typeList()
    {
        $data_list = DB::table('um_utility_type')
            ->join('um_utility_head', 'um_utility_type.assign_utility_head', '=', 'um_utility_head.hou_code')
            ->join('um_utility_group', 'um_utility_type.assign_utility_group', '=', 'um_utility_group.utility_group_code')
            ->where('um_utility_type.status', 'Active')
            ->orderby('um_utility_type.id', 'DESC')
            ->select('um_utility_type.*', 'um_utility_head.hou_title', 'um_utility_group.utility_group_name')->get();

        return view('accounts.utility_m_s.ut.utilityTypeList', compact('data_list'));
    }

    public function typeForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $utility_head = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();

        $data_list = DB::table('um_utility_type')
            ->join('um_utility_head', 'um_utility_type.assign_utility_head', '=', 'um_utility_head.hou_code')
            ->join('um_utility_group', 'um_utility_type.assign_utility_group', '=', 'um_utility_group.utility_group_code')
            ->where('um_utility_type.status', 'Active')
            ->orderby('um_utility_type.id', 'DESC')
            ->select('um_utility_type.*', 'um_utility_head.hou_title', 'um_utility_group.utility_group_name')->get();

        return view('accounts.utility_m_s.ut.utilityTypeForm', compact('data_list', 'companies', 'utility_head'));
    }

    public function getcompanytitlebyid_u_type(Request $request)
    {
        // dd($request);
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $utility_type_code = strtoupper($input['utility_type_code']);
        $utility_type_name = strtoupper($input['utility_type_name']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $head_of_utility_dropdown_data = DB::table('um_utility_head')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $head_of_utility_dropdown = '';
        $head_of_utility_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_utility_dropdown_data as $row) {
            $head_of_utility_dropdown .= '<option value="' . $row->hou_code . '">' . $row->hou_title . ' - (' . $row->hou_code . ')</option>';
        }

        $utility_group_dropdown_data = DB::table('um_utility_group')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_group_dropdown = '';
        $utility_group_dropdown .= '<option value="">Select</option>';
        foreach ($utility_group_dropdown_data as $row) {
            $utility_group_dropdown .= '<option value="' . $row->utility_group_code . '">' . $row->utility_group_name . ' - (' . $row->utility_group_code . ')</option>';
        }

        $check_duplicate = DB::select("select * from um_utility_type where assign_company='" . $assign_company . "' and assign_utility_head='" . $assign_utility_head . "' and assign_utility_group='" . $assign_utility_group . "' and utility_type_code='" . $utility_type_code . "' and utility_type_name='" . $utility_type_name . "'");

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
                'head_of_utility_dropdown' => $head_of_utility_dropdown,
                'utility_group_dropdown' => $utility_group_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function getutilityheadbyid_u_type(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $utility_type_code = strtoupper($input['utility_type_code']);
        $utility_type_name = strtoupper($input['utility_type_name']);

        $get_utility_head = DB::select("select * from um_utility_head where assign_company='" . $assign_company . "'");

        if ($get_utility_head) {

            $utility_head_title = $get_utility_head[0]->hou_title;
        } else {

            $utility_head_title = "";
        }

        $check_duplicate = DB::select("select * from um_utility_type where assign_company='" . $assign_company . "' and assign_utility_head='" . $assign_utility_head . "' and assign_utility_group='" . $assign_utility_group . "' and utility_type_code='" . $utility_type_code . "' and utility_type_name='" . $utility_type_name . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_head_title' => $utility_head_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getutilitygroupbyid_u_type(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $utility_type_code = strtoupper($input['utility_type_code']);
        $utility_type_name = strtoupper($input['utility_type_name']);

        $get_utility_group = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and utility_group_code='" . $assign_utility_group . "'");

        if ($get_utility_group) {

            $utility_group_title = $get_utility_group[0]->utility_group_name;
        } else {

            $utility_group_title = "";
        }

        $check_duplicate = DB::select("select * from um_utility_type where assign_company='" . $assign_company . "' and assign_utility_head='" . $assign_utility_head . "' and assign_utility_group='" . $assign_utility_group . "' and utility_type_code='" . $utility_type_code . "' and utility_type_name='" . $utility_type_name . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_group_title' => $utility_group_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicatedata_u_type(Request $request)
    {

        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $utility_type_code = strtoupper($input['utility_type_code']);
        $utility_type_name = strtoupper($input['utility_type_name']);

        $check_duplicate = DB::select("select * from um_utility_type where assign_company='" . $assign_company . "' and assign_utility_head='" . $assign_utility_head . "' and assign_utility_group='" . $assign_utility_group . "' and utility_type_code='" . $utility_type_code . "' and utility_type_name='" . $utility_type_name . "'");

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


    public function u_typeSubmit(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_utility_head' => 'required',
                'assign_utility_group' => 'required',
                'utility_type_code' => 'required',
                'utility_type_name' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_utility_head.required' => 'This Field is Required',
                'assign_utility_group.required' => 'This Field is Required',
                'utility_type_code.required' => 'This Field is Required',
                'utility_type_name.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();
        $save_data = UtilityType::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_utility_head' => strtoupper($data['assign_utility_head']),
                'assign_utility_group' => strtoupper($data['assign_utility_group']),
                'utility_type_code' => strtoupper($data['utility_type_code']),
                'utility_type_name' => strtoupper($data['utility_type_name']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/utility/type')->with('success', 'Record Added Successfully');
    }


    //*************************************** Create Assign Consumer No ToCost Center ***************************************//



    public function assignConsumerCostCenterForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_operating_units')->select('*')->get();
        $faculties = DB::table('acc_faculties')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $departments = DB::table('acc_department')->select('*')->get();
        $utility_head = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $utility_type = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $consumers = DB::table('um_consumer_no')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $vendor = DB::table('acc_vendor_profile')->where('status', 'Active')->orderby('id', 'DESC')->get();

        $data_list = DB::table('um_consumer_no_to_cost_center')
            ->join('acc_department', 'um_consumer_no_to_cost_center.assign_department', '=', 'acc_department.department_code')
            ->join('acc_operating_units', 'um_consumer_no_to_cost_center.assign_project', '=', 'acc_operating_units.project_code')
            ->join('um_utility_head', 'um_consumer_no_to_cost_center.assign_head_utility', '=', 'um_utility_head.hou_code')
            ->join('acc_institute', 'um_consumer_no_to_cost_center.assign_institute', '=', 'acc_institute.institute_code')
            ->join('um_utility_group', 'um_consumer_no_to_cost_center.assign_utility_group', '=', 'um_utility_group.utility_group_code')
            ->join('um_utility_type', 'um_consumer_no_to_cost_center.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->join('um_consumer_no', 'um_consumer_no_to_cost_center.assign_consumer', '=', 'um_consumer_no.consumer_no_code')
            ->join('acc_faculties', 'um_consumer_no_to_cost_center.assign_faculty', '=', 'acc_faculties.faculty_code')
            ->where('um_consumer_no_to_cost_center.status', 'Active')
            ->orderby('um_consumer_no_to_cost_center.id', 'DESC')
            ->select('um_consumer_no_to_cost_center.*', 'acc_operating_units.project_name', 'um_utility_head.hou_title', 'acc_institute.institute_name', 'um_utility_type.utility_type_name', 'um_consumer_no.consumer_no_title', 'acc_faculties.faculty_name', 'acc_department.department_name', 'um_utility_group.utility_group_name')->get();

        return view('accounts.utility_m_s.consumer_no_to_cost_center.consumer_no_to_cost_center_Form', compact('companies', 'utility_head', 'utility_type', 'sub_gl', 'vendor', 'projects', 'faculties', 'departments', 'institutes', 'consumers', 'data_list'));
    }

    public function assignConsumerCostCenterList()
    {
        $data_list = DB::table('um_consumer_no_to_cost_center')
            ->join('acc_department', 'um_consumer_no_to_cost_center.assign_department', '=', 'acc_department.department_code')
            ->join('acc_operating_units', 'um_consumer_no_to_cost_center.assign_project', '=', 'acc_operating_units.project_code')
            ->join('um_utility_head', 'um_consumer_no_to_cost_center.assign_head_utility', '=', 'um_utility_head.hou_code')
            ->join('acc_institute', 'um_consumer_no_to_cost_center.assign_institute', '=', 'acc_institute.institute_code')
            ->join('um_utility_group', 'um_consumer_no_to_cost_center.assign_utility_group', '=', 'um_utility_group.utility_group_code')
            ->join('um_utility_type', 'um_consumer_no_to_cost_center.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->join('um_consumer_no', 'um_consumer_no_to_cost_center.assign_consumer', '=', 'um_consumer_no.consumer_no_code')
            ->join('acc_faculties', 'um_consumer_no_to_cost_center.assign_faculty', '=', 'acc_faculties.faculty_code')
            ->where('um_consumer_no_to_cost_center.status', 'Active')
            ->orderby('um_consumer_no_to_cost_center.id', 'DESC')
            ->select('um_consumer_no_to_cost_center.*', 'acc_operating_units.project_name', 'um_utility_head.hou_title', 'acc_institute.institute_name', 'um_utility_type.utility_type_name', 'um_consumer_no.consumer_no_title', 'acc_faculties.faculty_name', 'acc_department.department_name', 'um_utility_group.utility_group_name')->get();

        return view('accounts.utility_m_s.consumer_no_to_cost_center.consumer_no_to_cost_center_List', compact('data_list'));
    }

    public function assignConsumerCostCenterEdit(Request $request)
    {
        $input = $request->all();
        $id = base64_decode($input['id']);

        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_operating_units')->select('*')->get();
        $faculties = DB::table('acc_faculties')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $departments = DB::table('acc_department')->select('*')->get();
        $utility_head = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $utility_type = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $consumers = DB::table('um_consumer_no')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $vendor = DB::table('acc_vendor_profile')->where('status', 'Active')->orderby('id', 'DESC')->get();

        $data = DB::table('um_consumer_no_to_cost_center')->select('*')->where('id', $id)->first();

        return view("accounts.utility_m_s.consumer_no_to_cost_center.consumer_no_to_cost_center_Edit")->with(['data' => $data, 'companies' => $companies, 'projects' => $projects]);
    }


    public function assignConsumerCostCenterUpdate(Request $request)
    {
        // Validation
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_project' => 'required',
                'assign_faculty' => 'required',
                'assign_institute' => 'required',
                'assign_department' => 'required',
                'assign_head_utility' => 'required',
                'assign_utility_type' => 'required',
                'assign_utility_group' => 'required',
                'assign_consumer' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_project.required' => 'This Field is Required',
                'assign_faculty.required' => 'This Field is Required',
                'assign_institute.required' => 'This Field is Required',
                'assign_department.required' => 'This Field is Required',
                'assign_head_utility.required' => 'This Field is Required',
                'assign_utility_group.required' => 'This Field is Required',
                'assign_utility_type.required' => 'This Field is Required',
                'assign_consumer.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = AssignConsumerNoCost::find($id);
        $edit_data->assign_company = strtoupper($input['assign_company']);
        $edit_data->assign_project = strtoupper($input['assign_project']);
        $edit_data->assign_faculty = strtoupper($input['assign_faculty']);
        $edit_data->assign_institute = strtoupper($input['assign_institute']);
        $edit_data->assign_department = strtoupper($input['assign_department']);
        $edit_data->assign_head_utility = strtoupper($input['assign_head_utility']);
        $edit_data->assign_utility_group = strtoupper($input['assign_utility_group']);
        $edit_data->assign_utility_type = strtoupper($input['assign_utility_type']);
        $edit_data->assign_consumer = strtoupper($input['assign_consumer']);
        $edit_data->updated_by = $userprofile->emp_id;

        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/list/assign-consumer/cost-center')->with('success', 'Record Updated Successfully');
    }

    public function getcompanytitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $project_dropdown_data = DB::table('acc_operating_units')->select('*')->where('company_code', $assign_company)->get();

        $project_dropdown = '';
        $project_dropdown .= '<option value="">Select</option>';
        foreach ($project_dropdown_data as $row) {
            $project_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
        }

        $faculty_dropdown_data = DB::table('acc_faculties')->select('*')->where('company_code', $assign_company)->get();

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select</option>';
        foreach ($faculty_dropdown_data as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }

        $institute_dropdown_data = DB::table('acc_institute')->select('*')->where('company_code', $assign_company)->get();

        $institute_dropdown = '';
        $institute_dropdown .= '<option value="">Select</option>';
        foreach ($institute_dropdown_data as $row) {
            $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
        }

        $department_dropdown_data = DB::table('acc_department')->select('*')->where('faculty_code', $assign_faculty)->get();

        $department_dropdown = '';
        $department_dropdown .= '<option value="">Select</option>';
        foreach ($department_dropdown_data as $row) {
            $department_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_name . ')</option>';
        }

        $head_of_utility_dropdown_data = DB::table('um_utility_head')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $head_of_utility_dropdown = '';
        $head_of_utility_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_utility_dropdown_data as $row) {
            $head_of_utility_dropdown .= '<option value="' . $row->hou_code . '">' . $row->hou_title . ' - (' . $row->hou_code . ')</option>';
        }

        $utility_group_dropdown_data = DB::table('um_utility_group')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_group_dropdown = '';
        $utility_group_dropdown .= '<option value="">Select</option>';
        foreach ($utility_group_dropdown_data as $row) {
            $utility_group_dropdown .= '<option value="' . $row->utility_group_code . '">' . $row->utility_group_name . ' - (' . $row->utility_group_code . ')</option>';
        }

        $utility_type_dropdown_data = DB::table('um_utility_type')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_type_dropdown = '';
        $utility_type_dropdown .= '<option value="">Select</option>';
        foreach ($utility_type_dropdown_data as $row) {
            $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
        }

        $consumer_dropdown_data = DB::table('um_consumer_no')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $consumer_dropdown = '';
        $consumer_dropdown .= '<option value="">Select</option>';
        foreach ($consumer_dropdown_data as $row) {
            $consumer_dropdown .= '<option value="' . $row->consumer_no_code . '">' . $row->consumer_no_title . ' - (' . $row->consumer_no_code . ')</option>';
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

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
                'project_dropdown' => $project_dropdown,
                'faculty_dropdown' => $faculty_dropdown,
                'institute_dropdown' => $institute_dropdown,
                'department_dropdown' => $department_dropdown,
                'head_of_utility_dropdown' => $head_of_utility_dropdown,
                'utility_group_dropdown' => $utility_group_dropdown,
                'utility_type_dropdown' => $utility_type_dropdown,
                'consumer_dropdown' => $consumer_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getprojecttitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_project_title = DB::select("SELECT * FROM acc_operating_units WHERE company_code = ? AND project_code = ?", [$assign_company, $assign_project]);

        if ($get_project_title) {

            $project_title = $get_project_title[0]->project_name;
        } else {

            $project_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'project_title' => $project_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];
        return response()->json($output);
    }

    public function getfacultytitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_faculty_title = DB::select("SELECT * FROM acc_institute WHERE company_code = ? AND faculty_code = ?", [$assign_company, $assign_faculty]);

        if ($get_faculty_title) {

            $faculty_title = $get_faculty_title[0]->faculty_name;
        } else {

            $faculty_title = "";
        }

        ////////

        $department_dropdown_data = DB::table('acc_department')->select('*')->where('faculty_code', $assign_faculty)->get();

        $department_dropdown = '';
        $department_dropdown .= '<option value="">Select2</option>';
        foreach ($department_dropdown_data as $row) {
            $department_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        if ($department_dropdown_data) {

            $department_title = $department_dropdown_data[0]->department_name;
        } else {

            $department_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'faculty_title' => $faculty_title,
                'department_dropdown' => $department_dropdown,
                'department_title' => $department_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getinstitutetitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_institute_title = DB::select("SELECT * FROM acc_institute WHERE company_code = ? AND institute_code = ?", [$assign_company, $assign_institute]);

        if ($get_institute_title) {

            $institute_title = $get_institute_title[0]->institute_name;
        } else {

            $institute_title = "";
        }

        $project_dropdown_data = DB::table('acc_institute')->select('*')->where('institute_code', $assign_institute)->get();

        $project_dropdown = '';
        // $institute_dropdown .= '<option value="">Select</option>';
        foreach ($project_dropdown_data as $row) {
            $project_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
        }

        if ($project_dropdown_data) {

            $project_title = $project_dropdown_data[0]->project_name;
        } else {

            $project_title = "";
        }

        $faculty_dropdown_data = DB::table('acc_institute')->select('*')->where('institute_code', $assign_institute)->get();

        $faculty_dropdown = '';
        // $faculty_dropdown .= '<option value="">Select</option>';
        foreach ($faculty_dropdown_data as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }

        if ($faculty_dropdown_data) {

            $faculty_title = $faculty_dropdown_data[0]->faculty_name;
        } else {

            $faculty_title = "";
        }

        //////////
        $department_dropdown_data = DB::table('acc_department')->select('*')->where('faculty_code', $faculty_dropdown_data[0]->faculty_code)->get();

        $department_dropdown = '';
        $department_dropdown .= '<option value="">Select</option>';

        foreach ($department_dropdown_data as $row) {
            $department_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        if ($department_dropdown_data) {
            $department_title = $department_dropdown_data[0]->department_name;
        } else {
            $department_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'institute_title' => $institute_title,
                'project_dropdown' => $project_dropdown,
                'project_title' => $project_title,
                'faculty_dropdown' => $faculty_dropdown,
                'faculty_title' => $faculty_title,
                'department_dropdown' => $department_dropdown,
                'department_title' => $department_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getdepartmenttitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_department_title = DB::select("SELECT * FROM acc_department WHERE company_code = ? AND department_code = ?", [$assign_company, $assign_department]);

        if ($get_department_title) {

            $department_title = $get_department_title[0]->department_name;
        } else {

            $department_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'department_title' => $department_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getheadtitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_head_title = DB::select("select * from um_utility_head where assign_company='" . $assign_company . "'");

        if ($get_head_title) {

            $head_title = $get_head_title[0]->hou_title;
        } else {

            $head_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'head_title' => $head_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getutilitygroupbyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_utility_group_title = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and utility_group_code='" . $assign_utility_group . "'");
        $utility_type_dropdown = '';
        $consumer_dropdown = '';

        if (isset($get_utility_group_title)) {

            $utility_group_title = $get_utility_group_title[0]->utility_group_name;
            $utility_type_dropdown_data = DB::table('um_utility_type')->select('*')->where('assign_utility_group', $get_utility_group_title[0]->utility_group_code)->get();

            // $institute_dropdown .= '<option value="">Select</option>';
            foreach ($utility_type_dropdown_data as $row) {
                $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
            }

            if (isset($utility_type_dropdown_data)) {

                $utility_type_title = $utility_type_dropdown_data[0]->utility_type_name;
                $consumer_dropdown_data = DB::table('um_consumer_no')->select('*')->where('assign_company', $assign_company)->where('assign_utility_type', $utility_type_dropdown_data[0]->utility_type_code)->where('status', 'Active')->get();

                $consumer_dropdown .= '<option value="">Select</option>';
                foreach ($consumer_dropdown_data as $row) {
                    $consumer_dropdown .= '<option value="' . $row->consumer_no_code . '">' . $row->consumer_no_title . ' - (' . $row->consumer_no_code . ')</option>';
                }
            } else {

                $utility_type_title = "";
            }
        } else {

            $utility_group_title = "";
            $utility_type_title = "";
        }

        //////////

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_group_title' => $utility_group_title,
                'utility_type_dropdown' => $utility_type_dropdown,
                'utility_type_title' => $utility_type_title,
                'consumer_dropdown' => $consumer_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getutilitytitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_utility_title = DB::select("SELECT * FROM um_utility_type WHERE assign_company = ? AND utility_type_code = ?", [$assign_company, $assign_utility_type]);

        if ($get_utility_title) {

            $utility_title = $get_utility_title[0]->utility_type_name;
        } else {

            $utility_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_title' => $utility_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getconsumertitlebyid_for_consumerno_costcenter(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $get_consumer_title = DB::select("select * from um_consumer_no where assign_company='" . $assign_company . "' and consumer_no_code='" . $assign_consumer . "'");

        if ($get_consumer_title) {

            $consumer_title = $get_consumer_title[0]->consumer_no_title;
        } else {

            $consumer_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'consumer_title' => $consumer_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_for_assign_consumer(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_department = strtoupper($input['assign_department']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_consumer = strtoupper($input['assign_consumer']);

        $check_duplicate = DB::select("select * from um_consumer_no_to_cost_center where assign_company='" . $assign_company . "'
        and assign_project='" . $assign_project . "' and assign_faculty='" . $assign_faculty . "' and assign_institute='" . $assign_institute . "'
        and assign_department='" . $assign_department . "' and assign_head_utility='" . $assign_head_utility . "'
        and assign_utility_type='" . $assign_utility_type . "' and assign_consumer='" . $assign_consumer . "' and assign_utility_group='" . $assign_utility_group . "'");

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

    public function assignConsumerCostCenterReport(Request $request)
    {
        $assign_consumer_no_to_cost_center_list = [];
        $r_assign_company = null;
        $r_assign_project = null;
        $r_assign_faculty = null;
        $r_assign_institute = null;
        $r_assign_department = null;
        $r_assign_head_utility = null;
        $r_assign_utility_group = null;
        $r_assign_utility_type = null;

        if (isset($request->submitbtn)) {

            $r_assign_company = $request->assign_company;
            $r_assign_project = $request->assign_project;
            $r_assign_faculty = $request->assign_faculty;
            $r_assign_institute = $request->assign_institute;
            $r_assign_department = $request->assign_department;
            $r_assign_head_utility = $request->assign_head_utility;
            $r_assign_utility_group = $request->assign_utility_group;
            $r_assign_utility_type = $request->assign_utility_type;

            $assign_consumer_no_to_cost_center_list = DB::table('um_consumer_no_to_cost_center')->select('*')
                ->where('assign_company', $r_assign_company)->orwhere('assign_project', $r_assign_project)
                ->orwhere('assign_faculty', $r_assign_faculty)->orwhere('assign_institute', $r_assign_institute)
                ->orwhere('assign_department', $r_assign_department)->orwhere('assign_head_utility', $r_assign_head_utility)
                ->orwhere('assign_utility_group', $r_assign_utility_group)->orwhere('assign_utility_type', $r_assign_utility_type)

                ->join('acc_department', 'um_consumer_no_to_cost_center.assign_department', '=', 'acc_department.department_code')
                ->get();
        }
        return view('accounts.utility_m_s.consumer_no_to_cost_center.consumer_no_to_cost_center_Report', compact(
            'assign_consumer_no_to_cost_center_list',
            'r_assign_company',
            'r_assign_project',
            'r_assign_faculty',
            'r_assign_institute',
            'r_assign_department',
            'r_assign_head_utility',
            'r_assign_utility_group',
            'r_assign_utility_type',
        ));
    }

    public function assignConsumerCostCenterPDF(Request $request)
    {
        $r_assign_company = $request->pdf_assign_company;
        $r_assign_project = $request->pdf_assign_project;
        $r_assign_faculty = $request->pdf_assign_faculty;
        $r_assign_institute = $request->pdf_assign_institute;
        $r_assign_department = $request->pdf_assign_department;
        $r_assign_head_utility = $request->pdf_assign_head_utility;
        $r_assign_utility_group = $request->pdf_assign_utility_group;
        $r_assign_utility_type = $request->pdf_assign_utility_type;

        $assign_consumer_no_to_cost_center_list = DB::table('um_consumer_no_to_cost_center')->select('*')
            ->where('assign_company', $r_assign_company)->orwhere('assign_project', $r_assign_project)
            ->orwhere('assign_faculty', $r_assign_faculty)->orwhere('assign_institute', $r_assign_institute)
            ->orwhere('assign_department', $r_assign_department)->orwhere('assign_head_utility', $r_assign_head_utility)
            ->orwhere('assign_utility_group', $r_assign_utility_group)->orwhere('assign_utility_type', $r_assign_utility_type)
            ->join('acc_department', 'um_consumer_no_to_cost_center.assign_department', '=', 'acc_department.department_code')
            ->orderby('account_id', 'asc')->get();

        $duplicate_account_ids = DB::table('um_consumer_no_to_cost_center')
            ->select('account_id', DB::raw('COUNT(*) as count'))
            ->where('assign_company', $r_assign_company)
            ->orWhere('assign_project', $r_assign_project)
            ->orWhereNull('assign_faculty')->orWhereNull('assign_institute')
            ->orWhereNull('assign_department')->orWhereNull('assign_head_utility')
            ->orWhereNull('assign_utility_group')->orWhereNull('assign_utility_type')
            ->join('acc_department', 'um_consumer_no_to_cost_center.assign_department', '=', 'acc_department.department_code')
            ->groupBy('account_id')
            ->havingRaw('COUNT(*) > 1')
            ->orderBy('account_id', 'asc')
            ->get();

        $get_project_ids = DB::table('acc_operating_units')->where('project_code', $r_assign_project)->first();
        $get_faculty_ids = DB::table('acc_faculties')->where('faculty_code', $r_assign_faculty)->first();
        $get_department_ids = DB::table('acc_department')->where('department_code', $r_assign_department)->first();
        $get_institute_ids = DB::table('acc_institute')->where('institute_code', $r_assign_institute)->first();
        $get_utility_group_ids = DB::table('um_utility_group')->where('utility_group_code', $r_assign_utility_group)->first();

        //AR
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = [];

        if (isset($get_institute_ids)) {
            $institute_name_title = $get_institute_ids->institute_name;
        } else {
            $institute_name_title = "";
        }

        if (isset($get_utility_group_ids)) {
            $utility_group_name_title = $get_utility_group_ids->utility_group_name;
        } else {
            $utility_group_name_title = "";
        }

        if (isset($get_department_ids)) {
            $department_name_title = $get_department_ids->department_name;
        } else {
            $department_name_title = "";
        }

        if (isset($get_faculty_ids)) {
            $faculty_name_title = $get_faculty_ids->faculty_name;
        } else {
            $faculty_name_title = "";
        }

        if (isset($get_project_ids)) {
            $project_name_title = $get_project_ids->project_name;
        } else {
            $project_name_title = "HAMDARD UNIVERSITY";
        }

        PDF::setHeaderCallback(function ($pdf) use ($login_username, $project_name_title, $faculty_name_title, $department_name_title, $institute_name_title, $utility_group_name_title) {

            PDF::SetFont('times', '', 9);
            PDF::Text(226, 20, "From the Desk of");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(250, 20, $login_username);

            // Set font
            $userutl = url("/public/assets/images/payslip-logo.jpg");
            PDF::Image($userutl, 85, 0, 25, 25, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(109, 7, $project_name_title);
            PDF::SetFont('times', '', 10);
            PDF::Text(110, 14, $faculty_name_title);
            PDF::SetFont('times', '', 10);
            PDF::Text(110, 19, $institute_name_title);
            PDF::SetFont('times', '', 10);
            PDF::Text(110, 24, $department_name_title);
            PDF::SetFont('times', 'B', 14);
            $str = substr($utility_group_name_title, 0, 1);
            $str1 = substr($utility_group_name_title, 1, strlen($utility_group_name_title) - 1);
            $str2 = $str . strtolower($str1);
            PDF::Text(164, 31.5, $str2);


            PDF::SetFont('times', 'B', 15);
            PDF::Text(136, 31, "List Report");
            // PDF::line(130, 36, 150, 36);

            PDF::SetFont('times', 'B', 10);
            // PDF::Text(109, 28, "Period From " . date('d-M-Y', strtotime($from_date)) . " To " . date('d-M-Y', strtotime($to_date)) . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(265, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(270, 10, "(" . date('h:m a') . ")");

            PDF::SetFont('times', 'B', 8);
            $tbl = '<table border="1">
            <tr>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Project</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Faculty</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Institute</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Department</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Utility Head</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Utility Group</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Utility Type</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Consumer No.</th>
                <th align="center" bgcolor="#CCCCCC" width="110px"><br><br>Account ID.</th>
            </tr>';
            $tbl .= '</table>';
            $pdf->SetXY(5, 60);
            $pdf->writeHTMLCell(295, 0, 9.5, 40, $tbl, 0, 0, 0, true, 'C', true);

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(560, 8, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('List Report');
        PDF::SetSubject('List Report');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        PDF::setPageOrientation('L');

        // Set Margins
        PDF::SetMargins(0, 48, 0);

        // Set Auto Page Breaks
        PDF::SetAutoPageBreak(TRUE, 1);

        // Set Image Scale Factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 9);
        $acc_ids = [];
        foreach ($duplicate_account_ids as $key => $data_acc) {
            $acc_ids[] = $data_acc->account_id;
        }

        $tbl = '<table border="1">';

        $previous_account_id = "";
        $bg_color = "";

        // For Fee Ledger
        foreach ($assign_consumer_no_to_cost_center_list as $key => $item) {

            if (in_array($item->account_id, $acc_ids)) {
                // Generate random RGB values
                if ($item->account_id != $previous_account_id) {
                    $red = mt_rand(0, 255);
                    $green = mt_rand(0, 255);
                    $blue = mt_rand(0, 255);
                    $bg_color = "#" . sprintf("%02x%02x%02x", $red, $green, $blue);
                } else {
                    // $bg_color = "white";
                }
            } else {
                $bg_color = "";
            }

            $tbl .= '<tr>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_project . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_faculty . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_institute . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_department . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_head_utility . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_utility_group . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_utility_type . '</td>';
            $tbl .= '<td align="center" width="110px">&nbsp;' . $item->assign_consumer . '</td>';
            $tbl .= '<td align="center" width="110px" style="background-color:' . $bg_color . ';">&nbsp;' . $item->account_id . '</td>';
            $tbl .= '</tr>';

            $previous_account_id = $item->account_id;
        }

        // Report Total
        $tbl .= '</table>';

        // PDF::SetXY(5, 50);
        PDF::writeHTMLCell(309, 0, 8.5, 48, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('Assign-Consumer-No.-To-Cost-Center-Report.pdf', 'I');
        // Trial
    }

    public function assignConsumerCostCenterCompany(Request $request)
    {
        $input = $request->all();

        $company_name = DB::select("select * from acc_companies where company_code='" . $input['assign_company'] . "'");

        $project = DB::table('acc_operating_units')->select('*')->where('company_code', $input['assign_company'])->get();

        $project_dropdown = '';
        $project_dropdown .= '<option value="">Select Operating Unit</option>';
        foreach ($project as $row) {
            $project_dropdown .= '<option value="' . $row->project_code . '">' . $row->project_name . ' - (' . $row->project_code . ')</option>';
        }

        $faculty = DB::table('acc_faculties')->select('*')->where('company_code', $input['assign_company'])->get();

        $faculty_dropdown = '';
        $faculty_dropdown .= '<option value="">Select Faculty</option>';
        foreach ($faculty as $row) {
            $faculty_dropdown .= '<option value="' . $row->faculty_code . '">' . $row->faculty_name . ' - (' . $row->faculty_code . ')</option>';
        }

        $institute = DB::table('acc_institute')->where('company_code', $input['assign_company'])->get();

        $institute_dropdown = '';
        $institute_dropdown .= '<option value="">Select Institute</option>';
        foreach ($institute as $row) {
            $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
        }

        $department = DB::table('acc_department')->where('company_code', $input['assign_company'])->get();

        $department_dropdown = '';
        $department_dropdown .= '<option value="">Select Department</option>';
        foreach ($department as $row) {
            $department_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        $utility_head = DB::table('um_utility_head')->where('assign_company', $input['assign_company'])->get();

        $utility_head_dropdown = '';
        $utility_head_dropdown .= '<option value="">Select Utility Head</option>';
        foreach ($utility_head as $row) {
            $utility_head_dropdown .= '<option value="' . $row->hou_code . '">' . $row->hou_title . ' - (' . $row->hou_code . ')</option>';
        }

        $utility_group = DB::table('um_utility_group')->where('assign_company', $input['assign_company'])->get();

        $utility_group_dropdown = '';
        $utility_group_dropdown .= '<option value="">Select Utility Group</option>';
        foreach ($utility_group as $row) {
            $utility_group_dropdown .= '<option value="' . $row->utility_group_code . '">' . $row->utility_group_name . ' - (' . $row->utility_group_code . ')</option>';
        }

        $utility_type = DB::table('um_utility_type')->where('assign_company', $input['assign_company'])->get();

        $utility_type_dropdown = '';
        $utility_type_dropdown .= '<option value="">Select Utility Type</option>';
        foreach ($utility_type as $row) {
            $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
        }

        $html = $company_name[0];
        return response()->json([
            'html' => $html,
            'status' => true,
            'code' => 201,
            'project' => $project_dropdown,
            'faculty' => $faculty_dropdown,
            'utility_head' => $utility_head_dropdown,
            'utility_group' => $utility_group_dropdown,
            'utility_type' => $utility_type_dropdown,
            'institute' => $institute_dropdown,
            'department' => $department_dropdown,
        ]);
    }

    public function get_getinstitutebyproject_forcostcenter(Request $request)
    {
        $input = $request->all();

        $institute = DB::table('acc_institute')->where('project_code', $input['assign_institute'])->get();

        $institute_dropdown = '';
        $institute_dropdown .= '<option value="">Select Institute</option>';
        foreach ($institute as $row) {
            $institute_dropdown .= '<option value="' . $row->institute_code . '">' . $row->institute_name . ' - (' . $row->institute_code . ')</option>';
        }

        return response()->json([
            'institute' => $institute_dropdown
        ]);
    }

    public function get_getdeptbyfaculty_forcostcenter(Request $request)
    {
        $input = $request->all();

        $department = DB::table('acc_department')->where('faculty_code', $input['assign_faculty'])->get();

        $department_dropdown = '';
        $department_dropdown .= '<option value="">Select Department</option>';
        foreach ($department as $row) {
            $department_dropdown .= '<option value="' . $row->department_code . '">' . $row->department_name . ' - (' . $row->department_code . ')</option>';
        }

        return response()->json([
            'department' => $department_dropdown
        ]);
    }

    // public function getProjectName($projectCode)
    // {
    //     $project = Project::where('project_code', $projectCode)->first();
    //     if ($project) {
    //         return response()->json(['success' => true, 'project_name' => $project->project_name]);
    //     } else {
    //         return response()->json(['success' => false]);
    //     }
    // }

    public function assignConsumerCostCenterSubmit(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_project' => 'required',
                'assign_faculty' => 'required',
                'assign_institute' => 'required',
                'assign_department' => 'required',
                'assign_head_utility' => 'required',
                'assign_utility_type' => 'required',
                'assign_utility_group' => 'required',
                'assign_consumer' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_project.required' => 'This Field is Required',
                'assign_faculty.required' => 'This Field is Required',
                'assign_institute.required' => 'This Field is Required',
                'assign_department.required' => 'This Field is Required',
                'assign_head_utility.required' => 'This Field is Required',
                'assign_utility_group.required' => 'This Field is Required',
                'assign_utility_type.required' => 'This Field is Required',
                'assign_consumer.required' => 'This Field is Required',
            ]
        );

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignConsumerNoCost::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_project' => strtoupper($data['assign_project']),
                'assign_faculty' => strtoupper($data['assign_faculty']),
                'assign_institute' => strtoupper($data['assign_institute']),
                'assign_department' => strtoupper($data['assign_department']),
                'assign_head_utility' => strtoupper($data['assign_head_utility']),
                'assign_utility_group' => strtoupper($data['assign_utility_group']),
                'assign_utility_type' => strtoupper($data['assign_utility_type']),
                'assign_consumer' => strtoupper($data['assign_consumer']),
                'created_by' => $userprofile->emp_id,
                'created_at' => Carbon::now(),
            ]
        );

        return redirect('/form/assign-consumer/cost-center')->with('success', 'Record Added Successfully');
    }





    //*************************************** Assign Item And Vendor Account Start ***************************************//




    public function assignItemVendorAccList()
    {
        $data_list = DB::table('um_assign_item_and_vendor_acc')
            ->join('um_utility_head', 'um_assign_item_and_vendor_acc.utility_head_code', '=', 'um_utility_head.hou_code')
            ->join('um_utility_type', 'um_assign_item_and_vendor_acc.utility_type_code', '=', 'um_utility_type.utility_type_code')
            ->join('acc_sub_gl_accounts', 'um_assign_item_and_vendor_acc.assign_sub_gl_acc', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->join('acc_vendor_profile', 'um_assign_item_and_vendor_acc.assign_vendor_acc', '=', 'acc_vendor_profile.vendor_type_code')
            ->where('um_assign_item_and_vendor_acc.status', 'Active')
            ->orderby('um_assign_item_and_vendor_acc.id', 'DESC')
            ->select('um_assign_item_and_vendor_acc.*', 'um_utility_head.hou_title', 'um_utility_type.utility_type_name', 'acc_sub_gl_accounts.sub_gl_acc', 'acc_vendor_profile.vendor_company_name')->get();

        return view('accounts.utility_m_s.assign_item_and_vendor_acc_to_utility_type.assign_item_vendor_utility_type_List', compact('data_list'));
    }

    public function assignItemVendorAccForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $utility_head = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $utility_type = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $sub_gl = DB::table('acc_sub_gl_accounts')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $vendor = DB::table('acc_vendor_profile')->where('status', 'Active')->orderby('id', 'DESC')->get();

        $data_list = DB::table('um_assign_item_and_vendor_acc')

            ->join('um_utility_head', 'um_assign_item_and_vendor_acc.assign_head_utility', '=', 'um_utility_head.hou_code')
            ->join('um_utility_type', 'um_assign_item_and_vendor_acc.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->join('acc_sub_gl_accounts', 'um_assign_item_and_vendor_acc.assign_sub_gl_acc', '=', 'acc_sub_gl_accounts.sub_gl_acc_code')
            ->join('acc_vendor_profile', 'um_assign_item_and_vendor_acc.assign_vendor_acc', '=', 'acc_vendor_profile.id')

            ->where('um_assign_item_and_vendor_acc.status', 'Active')
            ->orderby('um_assign_item_and_vendor_acc.id', 'DESC')
            ->select('um_assign_item_and_vendor_acc.*', 'um_utility_head.hou_title', 'um_utility_type.utility_type_name', 'acc_sub_gl_accounts.sub_gl_acc', 'acc_vendor_profile.vendor_company_name')->get();

        return view('accounts.utility_m_s.assign_item_and_vendor_acc_to_utility_type.assign_item_vendor_utility_type_Form', compact('companies', 'utility_head', 'utility_type', 'sub_gl', 'vendor', 'data_list'));
    }

    public function getcompanytitlebyid_ass_item_vendor_acc(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_sub_gl_acc = strtoupper($input['assign_sub_gl_acc']);
        $assign_vendor_acc = strtoupper($input['assign_vendor_acc']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $head_of_utility_dropdown_data = DB::table('um_utility_head')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $head_of_utility_dropdown = '';
        $head_of_utility_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_utility_dropdown_data as $row) {
            $head_of_utility_dropdown .= '<option value="' . $row->hou_code . '">' . $row->hou_title . ' - (' . $row->hou_code . ')</option>';
        }

        $utility_type_dropdown_data = DB::table('um_utility_type')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $utility_type_dropdown = '';
        $utility_type_dropdown .= '<option value="">Select</option>';
        foreach ($utility_type_dropdown_data as $row) {
            $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
        }

        $sub_gl_dropdown_data = DB::table('acc_sub_gl_accounts')->select('*')->where('company', $company_code)->where('status', 'Active')->get();

        $sub_gl_dropdown = '';
        $sub_gl_dropdown .= '<option value="">Select</option>';
        foreach ($sub_gl_dropdown_data as $row) {
            $sub_gl_dropdown .= '<option value="' . $row->sub_gl_acc_code . '">' . $row->sub_gl_acc . ' - (' . $row->sub_gl_acc_code . ')</option>';
        }

        $vendor_dropdown_data = DB::table('acc_vendor_profile')->select('*')->where('assign_company', $company_code)->where('status', 'Active')->get();

        $vendor_dropdown = '';
        $vendor_dropdown .= '<option value="">Select</option>';
        foreach ($vendor_dropdown_data as $row) {
            $vendor_dropdown .= '<option value="' . $row->id . '">' . $row->vendor_company_name . ' - (' . $row->id . ')</option>';
        }

        $check_duplicate = DB::select("select * from um_assign_item_and_vendor_acc where assign_company='" . $company_code . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and assign_sub_gl_acc='" . $assign_sub_gl_acc . "'
         and assign_vendor_acc='" . $assign_vendor_acc . "'");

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
                'head_of_utility_dropdown' => $head_of_utility_dropdown,
                'utility_type_dropdown' => $utility_type_dropdown,
                'sub_gl_dropdown' => $sub_gl_dropdown,
                'vendor_dropdown' => $vendor_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }


    public function getheadtitlebyid_ass_item_vendor_acc(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_sub_gl_acc = strtoupper($input['assign_sub_gl_acc']);
        $assign_vendor_acc = strtoupper($input['assign_vendor_acc']);

        $get_utility_title = DB::select("select * from um_utility_head where assign_company='" . $company_code . "'");

        if ($get_utility_title) {

            $utility_title = $get_utility_title[0]->hou_title;
        } else {

            $utility_title = "";
        }

        $check_duplicate = DB::select("select * from um_assign_item_and_vendor_acc where assign_company='" . $company_code . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and assign_sub_gl_acc='" . $assign_sub_gl_acc . "'
         and assign_vendor_acc='" . $assign_vendor_acc . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate

        $output = [
            'response' =>
            [
                'utility_title' => $utility_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getutilitytypetitlebyid_ass_item_vendor_acc(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_sub_gl_acc = strtoupper($input['assign_sub_gl_acc']);
        $assign_vendor_acc = strtoupper($input['assign_vendor_acc']);

        $get_utility_type_title = DB::select("select * from um_utility_type where assign_company='" . $company_code . "' and utility_type_code='" . $assign_utility_type . "'");

        if ($get_utility_type_title) {

            $utility_type_title = $get_utility_type_title[0]->utility_type_name;
        } else {

            $utility_type_title = "";
        }

        $check_duplicate = DB::select("select * from um_assign_item_and_vendor_acc where assign_company='" . $company_code . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and assign_sub_gl_acc='" . $assign_sub_gl_acc . "'
        and assign_vendor_acc='" . $assign_vendor_acc . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_type_title' => $utility_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function getassignsubglbyid_ass_item_vendor_acc(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_sub_gl_acc = strtoupper($input['assign_sub_gl_acc']);
        $assign_vendor_acc = strtoupper($input['assign_vendor_acc']);

        $get_sub_gl_title = DB::select("select * from acc_sub_gl_accounts where sub_gl_acc_code='" . $assign_sub_gl_acc . "'");

        if ($get_sub_gl_title) {

            $sub_gl_title = $get_sub_gl_title[0]->sub_gl_acc;
        } else {

            $sub_gl_title = "";
        }

        $check_duplicate = DB::select("select * from um_assign_item_and_vendor_acc where assign_company='" . $company_code . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and assign_sub_gl_acc='" . $assign_sub_gl_acc . "'
         and assign_vendor_acc='" . $assign_vendor_acc . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'sub_gl_title' => $sub_gl_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getassignvendorbyid_ass_item_vendor_acc(Request $request)
    {
        $input = $request->all();

        $company_code = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_sub_gl_acc = strtoupper($input['assign_sub_gl_acc']);
        $assign_vendor_acc = strtoupper($input['assign_vendor_acc']);

        $get_vendor_title = DB::select("select * from acc_vendor_profile where assign_company='" . $company_code . "' and id='" . $assign_vendor_acc . "'");

        if ($get_vendor_title) {

            $vendor_title = $get_vendor_title[0]->vendor_company_name;
        } else {

            $vendor_title = "";
        }

        $check_duplicate = DB::select("select * from um_assign_item_and_vendor_acc where assign_company='" . $company_code . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and assign_sub_gl_acc='" . $assign_sub_gl_acc . "'
         and assign_vendor_acc='" . $assign_vendor_acc . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'vendor_title' => $vendor_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function assignItemVendorAccSubmit(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_utility' => 'required',
                'assign_utility_type' => 'required',
                'assign_sub_gl_acc' => 'required',
                'assign_vendor_acc' => 'required'
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_utility.required' => 'This Field is Required',
                'assign_utility_type.required' => 'This Field is Required',
                'assign_sub_gl_acc.required' => 'This Field is Required',
                'assign_vendor_acc.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignItemVendorAcc::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_utility' => strtoupper($data['assign_head_utility']),
                'assign_utility_type' => strtoupper($data['assign_utility_type']),
                'assign_sub_gl_acc' => strtoupper($data['assign_sub_gl_acc']),
                'assign_vendor_acc' => strtoupper($data['assign_vendor_acc']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/assign-item/vendor-account')->with('success', 'Record Added Successfully');
    }


    //*************************************** Assign Item And Vendor Account End ***************************************//


    //*************************************** Consumer No Start ***************************************//


    public function consumerNmuberAccList()
    {
        $data_list = DB::table('um_consumer_no')
            ->join('um_utility_head', 'um_consumer_no.assign_head_utility', '=', 'um_utility_head.hou_code')
            ->join('um_utility_group', 'um_consumer_no.assign_utility_group', '=', 'um_utility_group.utility_group_code')
            ->join('um_utility_type', 'um_consumer_no.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->where('um_consumer_no.status', 'Active')
            ->orderby('um_consumer_no.id', 'DESC')
            ->select('um_consumer_no.*', 'um_utility_head.hou_title', 'um_utility_type.utility_type_name', 'um_utility_group.utility_group_name')->get();

        return view('accounts.utility_m_s.cn.cNList', compact('data_list'));
    }

    public function consumerNumberAccForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $utility_head = DB::table('um_utility_head')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $utility_type = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();

        $data_list = DB::table('um_consumer_no')
            ->join('um_utility_head', 'um_consumer_no.assign_head_utility', '=', 'um_utility_head.hou_code')
            ->join('um_utility_group', 'um_consumer_no.assign_utility_group', '=', 'um_utility_group.utility_group_code')
            ->join('um_utility_type', 'um_consumer_no.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->where('um_consumer_no.status', 'Active')
            ->orderby('um_consumer_no.id', 'DESC')
            ->select('um_consumer_no.*', 'um_utility_head.hou_title', 'um_utility_type.utility_type_name', 'um_utility_group.utility_group_name')->get();

        return view('accounts.utility_m_s.cn.cNForm', compact('companies', 'utility_head', 'utility_type', 'data_list'));
    }

    public function getcompanytitlebyid_for_consumer_no(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $consumer_no_code = strtoupper($input['consumer_no_code']);
        $consumer_no_title = strtoupper($input['consumer_no_title']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $head_of_utility_dropdown_data = DB::table('um_utility_head')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $head_of_utility_dropdown = '';
        $head_of_utility_dropdown .= '<option value="">Select</option>';
        foreach ($head_of_utility_dropdown_data as $row) {
            $head_of_utility_dropdown .= '<option value="' . $row->hou_code . '">' . $row->hou_title . ' - (' . $row->hou_code . ')</option>';
        }

        $utility_group_dropdown_data = DB::table('um_utility_group')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_group_dropdown = '';
        $utility_group_dropdown .= '<option value="">Select</option>';
        foreach ($utility_group_dropdown_data as $row) {
            $utility_group_dropdown .= '<option value="' . $row->utility_group_code . '">' . $row->utility_group_name . ' - (' . $row->utility_group_code . ')</option>';
        }

        $utility_type_dropdown_data = DB::table('um_utility_type')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_type_dropdown = '';
        $utility_type_dropdown .= '<option value="">Select</option>';
        foreach ($utility_type_dropdown_data as $row) {
            $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
        }

        $check_duplicate = DB::select("select * from um_consumer_no where assign_company='" . $assign_company . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and consumer_no_code='" . $consumer_no_code . "'
         and consumer_no_title='" . $consumer_no_title . "' and assign_utility_group='" . $assign_utility_group . "'");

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
                'head_of_utility_dropdown' => $head_of_utility_dropdown,
                'utility_group_dropdown' => $utility_group_dropdown,
                'utility_type_dropdown' => $utility_type_dropdown,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getheadtitlebyid_for_consumer_no(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $consumer_no_code = strtoupper($input['consumer_no_code']);
        $consumer_no_title = strtoupper($input['consumer_no_title']);

        $get_utility_title = DB::select("select * from um_utility_head where assign_company='" . $assign_company . "'");

        // dd($get_utility_title);

        if ($get_utility_title) {

            $utility_title = $get_utility_title[0]->hou_title;
        } else {

            $utility_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no where assign_company='" . $assign_company . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and consumer_no_code='" . $consumer_no_code . "'
         and consumer_no_title='" . $consumer_no_title . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  check duplicate

        $output = [
            'response' =>
            [
                'utility_title' => $utility_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getutilitygrouptitlebyid_for_consumer_no(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $consumer_no_code = strtoupper($input['consumer_no_code']);
        $consumer_no_title = strtoupper($input['consumer_no_title']);

        $get_utility_group_title = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and utility_group_code='" . $assign_utility_group . "'");
        $utility_type_dropdown = '';
        // dd($get_utility_group_title);
        if (isset($get_utility_group_title)) {

            $utility_group_title = $get_utility_group_title[0]->utility_group_name;
            $utility_type_dropdown_data = DB::table('um_utility_type')->select('*')->where('assign_utility_group', $get_utility_group_title[0]->utility_group_code)->get();


            // $institute_dropdown .= '<option value="">Select</option>';
            foreach ($utility_type_dropdown_data as $row) {
                $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
            }

            if (isset($utility_type_dropdown_data)) {

                $utility_type_title = $utility_type_dropdown_data[0]->utility_type_name;
            } else {

                $utility_type_title = "";
            }
        } else {

            $utility_group_title = "";
            $utility_type_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no where assign_company='" . $assign_company . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and consumer_no_code='" . $consumer_no_code . "'
         and consumer_no_title='" . $consumer_no_title . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_group_title' => $utility_group_title,
                'utility_type_dropdown' => $utility_type_dropdown,
                'utility_type_title' => $utility_type_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function getutilitytypetitlebyid_for_consumer_no(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $consumer_no_code = strtoupper($input['consumer_no_code']);
        $consumer_no_title = strtoupper($input['consumer_no_title']);

        $get_utility_type_title = DB::select("select * from um_utility_type where assign_company='" . $assign_company . "' and utility_type_code='" . $assign_utility_type . "'");

        // dd($get_utility_title);

        if ($get_utility_type_title) {

            $utility_type_title = $get_utility_type_title[0]->utility_type_name;
        } else {

            $utility_type_title = "";
        }

        $check_duplicate = DB::select("select * from um_consumer_no where assign_company='" . $assign_company . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and consumer_no_code='" . $consumer_no_code . "'
         and consumer_no_title='" . $consumer_no_title . "' and assign_utility_group='" . $assign_utility_group . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_type_title' => $utility_type_title,
                'duplicate_error' => $duplicate_error,
            ],

        ];

        return response()->json($output);
    }

    public function checkduplicatedata_for_consumer_no(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_head_utility = strtoupper($input['assign_head_utility']);
        $assign_utility_group = strtoupper($input['assign_utility_group']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $consumer_no_code = strtoupper($input['consumer_no_code']);
        $consumer_no_title = strtoupper($input['consumer_no_title']);

        //  Check Duplicate
        $check_duplicate = DB::select("select * from um_consumer_no where assign_company='" . $assign_company . "'
        and assign_head_utility='" . $assign_head_utility . "' and assign_utility_type='" . $assign_utility_type . "' and consumer_no_code='" . $consumer_no_code . "'
         and consumer_no_title='" . $consumer_no_title . "' and assign_utility_group='" . $assign_utility_group . "'");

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

    public function CunsumerNoSubmit(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_head_utility' => 'required',
                'assign_utility_group' => 'required',
                'assign_utility_type' => 'required',
                'consumer_no_code' => 'required',
                'consumer_no_title' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_head_utility.required' => 'This Field is Required',
                'assign_utility_group.required' => 'This Field is Required',
                'assign_utility_type.required' => 'This Field is Required',
                'consumer_no_code.required' => 'This Field is Required',
                'consumer_no_title.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = AssignConsumerNo::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_head_utility' => strtoupper($data['assign_head_utility']),
                'assign_utility_group' => strtoupper($data['assign_utility_group']),
                'assign_utility_type' => strtoupper($data['assign_utility_type']),
                'consumer_no_code' => strtoupper($data['consumer_no_code']),
                'consumer_no_title' => strtoupper($data['consumer_no_title']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/consumer/number')->with('success', 'Record Added Successfully');
    }


    //*************************************** Consumer No End ***************************************//



    //*************************************** Utility Financial Advice Start ***************************************//




    public function UtilityFinancialAdviceList(Request $request)
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_operating_units')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $utility_types = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();
        $departments = DB::table('acc_department')->select('*')->get();
        $measurements = DB::table('acc_measurement_of_unit')->select('*')->get();
        $consumers = DB::table('um_consumer_no')->select('*')->get();

        return view('accounts.utility_m_s.utility_financial_advice.utility_financial_advice_List', compact(
            'companies',
            'projects',
            'institutes',
            'utility_types',
            'departments',
            'measurements',
            'consumers',
            'items',
        ));
    }

    public function UtilityFinancialAdviceForm(Request $request)
    {
        try {
            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $faculties = DB::table('acc_faculties')->select('*')->get();
            $utility_types = DB::table('um_utility_type')->where('status', 'Active')->get();
            $departments = DB::table('acc_department')->select('*')->get();
            $measurements = DB::table('acc_measurement_of_unit')->select('*')->get();
            $consumers = DB::table('um_consumer_no')->select('*')->get();

            $items = DB::table('um_financial_advices')->get();

            return view('accounts.utility_m_s.utility_financial_advice.utility_financial_advice_Form', compact(
                'companies',
                'projects',
                'faculties',
                'institutes',
                'utility_types',
                'departments',
                'measurements',
                'consumers',
                'items',

            ));
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    // public function UtilityFinancialAdviceReport(Request $request)
    // {
    //     $financial_advice_data = [];
    //     $r_assign_ufa_no = null;
    //     $r_assign_date = null;
    //     $r_assign_company = null;
    //     $r_assign_print_date_time = null;
    //     $r_assign_vendor_title = null;

    //     if (isset($request->submitbtn)) {

    //         $r_assign_ufa_no = $request->assign_ufa_no;
    //         $r_assign_date = $request->assign_date;
    //         $r_assign_company = $request->assign_company;
    //         $r_assign_print_date_time = $request->assign_print_date_time;
    //         $r_assign_vendor_title = $request->assign_vendor_title;

    //         $financial_advice_data = DB::table('um_consumer_no_to_cost_center')->select('*')
    //             ->where('assign_company', $r_assign_company)->orwhere('assign_ufa_no', $r_assign_ufa_no)
    //             ->orwhere('assign_date', $r_assign_date)->orwhere('assign_print_date_time', $r_assign_print_date_time)
    //             ->orwhere('assign_vendor_title', $r_assign_vendor_title)->get();
    //     }
    //     return view('accounts.utility_m_s.utility_financial_advice.financial_advice_Report', compact(
    //         'financial_advice_data',
    //         'r_assign_company',
    //         'r_assign_ufa_no',
    //         'r_assign_date',
    //         'r_assign_print_date_time',
    //         'r_assign_vendor_title',
    //     ));
    // }

    public function getconsumerbyid_for_financial_advice(Request $request)
    {
        $input = $request->all();

        $assign_company = strtoupper($input['assign_company']);
        $assign_project = strtoupper($input['assign_project']);
        $assign_faculty = strtoupper($input['assign_faculty']);
        $assign_institute = strtoupper($input['assign_institute']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);


        $get_consumer_dropdown = DB::table('um_consumer_no')->select('*')->where('assign_utility_type', $input['assign_utility_type'])->get();

        $consumer_dropdown = '';
        $consumer_dropdown .= '<option value="">Select</option>';
        foreach ($get_consumer_dropdown as $row) {
            $consumer_dropdown .= '<option value="' . $row->consumer_no_code . '">' . $row->consumer_no_title . ' - (' . $row->consumer_no_title . ')</option>';
        }

        ///////////////////////
        $get_consumer_dropdown = DB::select("select * from um_consumer_no where assign_utility_type='" . $assign_utility_type . "'");

        if ($get_consumer_dropdown) {

            $consumer_title = $get_consumer_dropdown[0]->consumer_no_title;
        } else {

            $consumer_title = "";
        }
        //////////////////////////


        $output = [
            'response' =>
            [
                'consumer_dropdown' => $consumer_dropdown,
                //'consumer_title' => $consumer_title,
            ],

        ];

        return response()->json($output);
    }

    // public function UtilityFinancialAdviceViewBill2($id)
    // {
    //     $file =  DB::table('um_financial_advices_item')->where('id', $id)->first();

    //     if ($file) {
    //         return response()->file(storage_path('app/' . $file->path));
    //     } else {
    //         abort(404);
    //     }
    // }

    public function UtilityFinancialAdviceViewBill(Request $request)
    {
        try {
            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $utility_types = DB::table('um_utility_type')->where('status', 'Active')->get();
            $departments = DB::table('acc_department')->select('*')->get();
            $measurements = DB::table('acc_measurement_of_unit')->select('*')->get();

            $items = DB::table('um_financial_advices_item')->get();

            return view('accounts.utility_m_s.utility_financial_advice.utility_financial_advice_Bill', compact(
                'companies',
                'measurements',
                'projects',
                'institutes',
                'utility_types',
                'departments',
                'items',
            ));
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    // public function getcompanytitlebyid_for_utility_financial(Request $request)
    // {
    //     $input = $request->all();

    //     $assign_company = strtoupper($input['assign_company']);
    //     $assign_project = strtoupper($input['assign_project']);
    //     $assign_institute = strtoupper($input['assign_institute']);
    //     $assign_utility_type = strtoupper($input['assign_utility_type']);
    //     $description = strtoupper($input['description']);

    //     $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

    //     if ($get_company_title) {

    //         $company_title = $get_company_title[0]->company_name;
    //     } else {

    //         $company_title = "";
    //     }

    //     $check_duplicate = DB::select("select * from utility_financial_advice where assign_company='" . $assign_company . "'
    //     and assign_project='" . $assign_project . "' and assign_institute='" . $assign_institute . "' and assign_utility_type='" . $assign_utility_type . "'
    //      and description='" . $description . "'");

    //     if ($check_duplicate) {

    //         $duplicate_error = 1;
    //     } else {

    //         $duplicate_error = 0;
    //     }

    //     //  check Duplicate
    //     $output = [
    //         'response' =>
    //         [
    //             'company_title' => $company_title,
    //             'duplicate_error' => $duplicate_error,
    //         ],

    //     ];

    //     return response()->json($output);
    // }

    public function UtilityFinancialAdviceSubmit(Request $request)
    {
        // $ufa_no = DB::table('um_financial_advices')->max('ufa_no');

        // if ($ufa_no == null) {
        //     $ufa_no = 1;
        // } else {
        //     $ufa_no = $ufa_no + 1;
        // }

        $rules = [
            'billing_month' => 'required',
            'posting_date' => 'required',
            'assign_company' => 'required',
            'assign_project' => 'required',
            'assign_institute' => 'required',
            'assign_faculty' => 'required',
            'assign_utility_type' => 'required',
            'descriptions' => 'required',
        ];

        $messages = [
            'billing_month.required' => 'This Field is Required',
            'posting_date.required' => 'This Field is Required',
            'assign_company.required' => 'This Field is Required',
            'assign_project.required' => 'This Field is Required',
            'assign_institute.required' => 'This Field is Required',
            'assign_utility_type.required' => 'This Field is Required',
            'assign_faculty.required' => 'This Field is Required',
            'descriptions.required' => 'This Field is Required'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors($validator);
        }

        $check_duplicate = DB::table('um_financial_advices')
            ->where('billing_month', date('Y-m',  strtotime($request->billing_month)) . '-01')
            ->where('posting_date', date('Y-m-d',  strtotime($request->posting_date)))
            ->where('assign_company', $request->assign_company)
            ->where('assign_project', $request->assign_project)
            ->where('assign_institute', $request->assign_institute)
            ->where('assign_utility_type', $request->assign_utility_type)
            ->where('assign_faculty', $request->assign_faculty)
            ->where('descriptions', $request->descriptions)
            ->count() > 0;

        if ($check_duplicate) {
            $error = [
                'message' => 'UFA No. Already Exists'
            ];
            return redirect()
                ->back()
                ->withInput()
                ->withErrors($error);
        } else {

            // DB::beginTransaction();

            $userprofile = $request->session()->get('userinfo');

            $ufa_id =  DB::table('um_financial_advices')->insert([
                // 'ufa_no' => $ufa_no,
                'billing_month' => date('Y-m',  strtotime($request->billing_month)) . '-01',
                'posting_date' => date('Y-m-d',  strtotime($request->posting_date)),
                'assign_company' => $request->assign_company,
                'assign_project' => $request->assign_project,
                'assign_faculty' => $request->assign_faculty,
                'assign_institute' => $request->assign_institute,
                'assign_utility_type' => $request->assign_utility_type,
                'descriptions' => $request->descriptions,
                'created_by' => $userprofile->emp_id,
                'created_at' => Carbon::now(),

                // 'saved_as' => $request->saved_as,
                // 'is_active' => 1,
                // 'items' => count($request->items)
            ]);

            foreach ($request->department_id as $key => $item) {
                $depart = '';
                if (isset($request->assign_department)) {
                    $depart = $request->assign_department;
                } else {
                    $depart = $request->department_id[$key];
                }

                if (isset($request->upload_bill[$key])) {
                    $image = $request->upload_bill[$key];
                    $file_extension = $image->extension();
                    $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '.' . $file_extension);
                    $image->move(public_path() . '/utility/financial_advice_bill/' . '/', $filename);
                    $utility_bill = $filename;
                }

                if (isset($utility_bill)) {
                    $input_utility_bill = $utility_bill;
                } else {
                    $input_utility_bill = null;
                }

                $ufa_no = DB::table('um_financial_advices')->max('id');

                if ($item != null) {
                    DB::table('um_financial_advices_item')->insert([
                        'ufa_id' => $ufa_no,
                        'department_id' => $item,
                        'consumer_no' => $request->consumer_no[$key],
                        'measurement_unit' => $request->measurement_unit[$key],
                        'total_qty' => $request->total_qty[$key],
                        'price_per_unit' => $request->price_per_unit[$key],
                        'total_unit_amount' => $request->total_unit_amount[$key],
                        'other_charges' => $request->other_charges[$key],
                        'adv_income_tax' => $request->adv_income_tax[$key],
                        'total_bill_amount' => $request->total_bill_amount[$key],
                        'upload_file' => $input_utility_bill,
                        'created_by' => $userprofile->emp_id,
                        'created_at' => Carbon::now(),
                    ]);
                }
            }

            return redirect()->route('UtilityFinancialAdvice.form')->with('status', 'Successfully Saved As ' . $request->saved_as . 'UFA');
        }
    }

    // public function UtilityFinancialAdviceSubmit1(Request $request)
    // {
    //     $validator = Validator::make(
    //         $request->all(),
    //         [
    //             'billing_month' => 'required',
    //             'posting_date' => 'required',
    //             'assign_company' => 'required',
    //             'assign_project' => 'required',
    //             'assign_institute' => 'required',
    //             'assign_utility_type' => 'required',
    //             'descriptions' => 'required',
    //         ],
    //         [
    //             'billing_month.required' => 'This Field is Required',
    //             'posting_date.required' => 'This Field is Required',
    //             'assign_company.required' => 'This Field is Required',
    //             'assign_project.required' => 'This Field is Required',
    //             'assign_institute.required' => 'This Field is Required',
    //             'assign_utility_type.required' => 'This Field is Required',
    //             'descriptions.required' => 'This Field is Required'
    //         ]
    //     );

    //     // Return the message
    //     if ($validator->fails()) {
    //         return Redirect::back()->withErrors($validator);
    //     }

    //     $userprofile = $request->session()->get('userinfo');

    //     $data = $request->all();

    //     if ($request->hasfile('upload_bill')) {
    //         foreach ($request->file('upload_bill') as $image) {
    //             $file_extension = $image->extension();
    //             $filename = str_replace(' ', '_', date('Y-m-d') . rand(1, 999) . '-' . $file_extension);
    //             $image->move(public_path() . '/finance/bank_reconciliation/' . '/', $filename);
    //             $utility_bill[] = $filename;
    //         }
    //     }

    //     if (isset($utility_bill)) {
    //         $utility_bill = json_encode($utility_bill);
    //     } else {
    //         $utility_bill = null;
    //     }

    //     $save_data = UtilityFinancialAdvice::create(
    //         [
    //             'billing_month' => strtoupper($data['billing_month']),
    //             'posting_date' => strtoupper($data['posting_date']),
    //             'assign_company' => strtoupper($data['assign_company']),
    //             'assign_project' => strtoupper($data['assign_project']),
    //             'assign_institute' => strtoupper($data['assign_institute']),
    //             'assign_utility_type' => strtoupper($data['assign_utility_type']),
    //             'department_id' => strtoupper($data['department_id']),
    //             'consumer_no' => strtoupper($data['consumer_no']),
    //             'measurement_unit' => strtoupper($data['measurement_unit']),
    //             'total_qty' => strtoupper($data['total_qty']),
    //             'price_per_unit' => strtoupper($data['price_per_unit']),
    //             'total_unit_amount' => strtoupper($data['total_unit_amount']),
    //             'other_charges' => strtoupper($data['other_charges']),
    //             'adv_income_tax' => strtoupper($data['adv_income_tax']),
    //             'total_bill_amount' => strtoupper($data['total_bill_amount']),
    //             'upload_file' => $utility_bill,
    //             'descriptions' => strtoupper($data['descriptions']),
    //             'created_by' => $userprofile->emp_id,
    //         ]
    //     );

    //     return redirect('/form/utility_financial_advice')->with('success', 'Record Added Successfully');
    // }

    // public function UtilityFinancialAdviceFileUpload(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:xlsx,xls',
    //     ]);

    //     $path = $request->file('file')->getRealPath();
    //     $userprofile = $request->session()->get('userinfo');
    //     $data = Excel::toArray(new UtilityFinancialAdviceImport, $path);

    //     foreach ($data as $sheet) {
    //         foreach ($sheet as $row) {
    //             $row['created_by'] = $userprofile->emp_id;
    //             UtilityFinancialAdvice::create($row);
    //         }
    //     }
    //     return redirect('/form/utility_financial_advice')->with('success', 'File Uploaded Successfully');
    // }




    //*************************************** Utility Financial Advice End ***************************************//






    //*************************************** Utility Register Start ***************************************//




    public function utilityRegisterList(Request $request)
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $projects = DB::table('acc_operating_units')->select('*')->get();
        $institutes = DB::table('acc_institute')->select('*')->get();
        $utility_types = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();

        return view('accounts.utility_m_s.utility_register.utility_register_List', compact(
            'companies',
            'projects',
            'institutes',
            'utility_types',
        ));
    }

    public function getaccounttitlebyidforregiter(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['assign_company']);

        $get_account_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_account_title) {
            $acc_title = $get_account_title[0]->company_name;
        } else {
            $acc_title = "";
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'company_title' => $acc_title,
            ],
        ];
        return response()->json($output);
    }

    public function utilityRegisterForm(Request $request)
    {
        try {
            $utility_register_list = [];
            $r_assign_company = null;
            $r_assign_project = null;
            $r_assign_institute = null;
            $r_assign_faculty = null;
            $r_assign_utility_type = null;
            $r_from_month = null;
            $r_to_month = null;


            $companies = [];
            $projects = [];
            $institutes = [];
            $utility_types = [];
            $departments = [];
            $measurements = [];
            $faculty = [];
            $from_month = [];
            $to_month = [];


            $companies = DB::table('acc_companies')->select('*')->get();
            $projects = DB::table('acc_operating_units')->select('*')->get();
            $faculty = DB::table('acc_faculties')->select('*')->get();
            $institutes = DB::table('acc_institute')->select('*')->get();
            $utility_types = DB::table('um_utility_type')->where('status', 'Active')->get();
            $departments = DB::table('acc_department')->select('*')->get();
            $measurements = DB::table('acc_measurement_of_unit')->select('*')->get();

            $items = DB::table('um_financial_advices')->get();

            if (isset($request->submitbtn)) {
                $from_month = date('Y-m', strtotime($request->from_month)) . '-01';
                $to_month = date('Y-m', strtotime($request->to_month)) . '-01';
                $r_assign_company = $request->assign_company;
                $r_assign_project = $request->assign_project;
                $r_assign_institute = $request->assign_institute;
                $r_assign_utility_type = $request->assign_utility_type;
                $r_assign_faculty = $request->assign_faculty;
                $r_from_month = $request->from_month;
                $r_to_month = $request->to_month;

                $utility_register_list = DB::select("SELECT * FROM um_financial_advices ab WHERE
                (ab.assign_company='" . $r_assign_company . "' OR NVL('" . $r_assign_company . "','0')='0')
                AND (ab.assign_project='" . $r_assign_project . "' OR NVL('" . $r_assign_project . "','0')='0')
                AND (ab.assign_faculty='" . $r_assign_faculty . "' OR NVL('" . $r_assign_faculty . "','0')='0')
                AND (ab.assign_institute ='" . $r_assign_institute . "' OR NVL('" . $r_assign_institute . "','0')='0')
                AND (ab.assign_utility_type ='" . $r_assign_utility_type . "' OR NVL('" . $r_assign_utility_type . "','0')='0')
                AND TRUNC(ab.billing_month) BETWEEN '" . $from_month . "' AND '" . $to_month . "'");
            }

            return view('accounts.utility_m_s.utility_register.utility_register_Form', compact(
                'utility_register_list',
                'r_assign_company',
                'r_assign_project',
                'r_assign_institute',
                'r_assign_utility_type',
                'r_assign_faculty',
                'r_from_month',
                'r_to_month',
                'companies',
                'measurements',
                'projects',
                'institutes',
                'utility_types',
                'faculty',
                'departments',
                'items',
                'from_month',
                'to_month'
            ));
        } catch (Exception $e) {
            return response()->json('exception/error');
        }
    }

    public function utilityRegisterViewBill(Request $request, $id)
    {
        $utility_register_bill = DB::table('um_financial_advices_item')->where('ufa_id', $id)->get();

        return view('accounts.utility_m_s.utility_register.utility_register_Bill', compact('utility_register_bill'));
    }

    public function MergeBillPDF(Request $request)
    {
        // dd($request->input('files'));
        if ($request->has('files')) {
            $pdf = PDFMerger::init();

            foreach ($request->input('files') as $key => $value) {
                if (isset($value)) {
                    if (file_exists(public_path('/utility/financial_advice_bill/' . $value))) {
                        // dd('inside');
                        $pdf->addPDF(public_path('/utility/financial_advice_bill/' . $value), 'all');
                    }
                }
            }

            $fileName = time() . '-financial_advice_bill.pdf';
            $pdf->merge();
            $pdf->save(public_path('/utility/financial_advice_bill/' . $fileName));
            return response()->json(['path' => $fileName, 'status' => true]);
        } else {
            return response()->json(['status' => false]);
        }
    }

    // public function utilityRegisterReport(Request $request)
    // {
    //     $utility_register_list = [];
    //     $r_assign_company = null;
    //     $r_assign_project = null;
    //     $r_assign_institute = null;
    //     $companies  = [];
    //     $r_assign_department = null;
    //     $r_assign_utility_type = null;
    //     $from_month = null;
    //     $to_month = null;

    //     if (isset($request->submitbtn)) {

    //         $from_month = date('Y-m', strtotime($request->from_month));
    //         $to_month = date('Y-m', strtotime($request->to_month));
    //         $r_assign_company = $request->assign_company;
    //         $r_assign_project = $request->assign_project;
    //         $r_assign_institute = $request->assign_institute;
    //         $r_assign_department = $request->assign_department;
    //         $r_assign_utility_type = $request->assign_utility_type;

    //         $utility_register_list = DB::select("select
    //         *
    //         from um_financial_advices ab
    //         where
    //         (ab.assign_company='" . $r_assign_company . "' or nvl('" . $r_assign_company . "',0)=0)
    //         AND  (ab.assign_project='" . $r_assign_project . "' or nvl('" . $r_assign_project . "',0)=0)
    //         AND  (ab.assign_institute ='" . $r_assign_institute . "' or nvl('" . $r_assign_institute . "',0)=0)
    //         AND  (ab.assign_department ='" . $r_assign_department . "' or nvl('" . $r_assign_department . "',0)=0)
    //         AND  (ab.assign_utility_type ='" . $r_assign_utility_type . "' or nvl('" . $r_assign_utility_type . "',0)=0)
    //         AND  TRUNC(ab.transaction_date) between '" . $from_month . "' and '" . $to_month . "')");
    //     }

    //     return view('accounts.utility_m_s.utility_register.utility_register_Form', compact(
    //         'utility_register_list',
    //         'companies',
    //         'r_assign_company',
    //         'r_assign_project',
    //         'r_assign_institute',
    //         'r_assign_department',
    //         'r_assign_utility_type',
    //         'from_month',
    //         'to_month'
    //     ));
    // }




    //*************************************** Utility Register End ***************************************//






    //*************************************** Utility Group Start ***************************************//




    public function utilityGroupForm()
    {
        $companies = DB::table('acc_companies')->select('*')->get();
        $utility_type = DB::table('um_utility_type')->where('status', 'Active')->orderby('id', 'DESC')->get();

        $data_list = DB::table('um_utility_group')
            ->join('acc_companies', 'um_utility_group.assign_company', '=', 'acc_companies.company_code')
            ->join('um_utility_head', 'um_utility_group.assign_utility_head', '=', 'um_utility_head.hou_code')
            ->join('um_utility_type', 'um_utility_group.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->where('um_utility_group.status', 'Active')
            ->orderby('um_utility_group.id', 'DESC')
            ->select('um_utility_group.*', 'acc_companies.company_name', 'um_utility_type.utility_type_name', 'um_utility_head.hou_title')->get();

        return view('accounts.utility_m_s.utility_group.utilityGroupForm', compact('data_list', 'companies', 'utility_type'));
    }


    public function utilityGroupList()
    {
        $data_list = DB::table('um_utility_group')
            ->join('acc_companies', 'um_utility_group.assign_company', '=', 'acc_companies.company_code')
            ->join('um_utility_head', 'um_utility_group.assign_utility_head', '=', 'um_utility_head.hou_code')
            ->join('um_utility_type', 'um_utility_group.assign_utility_type', '=', 'um_utility_type.utility_type_code')
            ->where('um_utility_group.status', 'Active')
            ->orderby('um_utility_group.id', 'DESC')
            ->select('um_utility_group.*', 'acc_companies.company_name', 'um_utility_type.utility_type_name', 'um_utility_head.hou_title')->get();

        return view('accounts.utility_m_s.utility_group.utilityGroupList', compact('data_list'));
    }


    public function utilityGroupSubmit(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'assign_company' => 'required',
                'assign_utility_head' => 'required',
                'utility_group_code' => 'required',
                'utility_group_name' => 'required',
                'assign_utility_type' => 'required',
            ],
            [
                'assign_company.required' => 'This Field is Required',
                'assign_utility_head.required' => 'This Field is Required',
                'utility_group_code.required' => 'This Field is Required',
                'utility_group_name.required' => 'This Field is Required',
                'assign_utility_type.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = UtilityGroup::create(
            [
                'assign_company' => strtoupper($data['assign_company']),
                'assign_utility_type' => strtoupper($data['assign_utility_type']),
                'assign_utility_head' => strtoupper($data['assign_utility_head']),
                'utility_group_code' => strtoupper($data['utility_group_code']),
                'utility_group_name' => strtoupper($data['utility_group_name']),
                'created_by' => $userprofile->emp_id,
            ]
        );

        return redirect('/form/utility/group')->with('success', 'Record Added Successfully');
    }


    public function getcompanytitlebyid_forutilitygroup(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $utility_group_code = strtoupper($input['utility_group_code']);
        $utility_group_name = strtoupper($input['utility_group_name']);

        $get_company_title = DB::select("select * from acc_companies where company_code='" . $assign_company . "'");

        if ($get_company_title) {

            $company_title = $get_company_title[0]->company_name;
        } else {

            $company_title = "";
        }

        $utility_head_dropdown_data = DB::table('um_utility_head')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_head_dropdown = '';
        $utility_head_dropdown .= '<option value="">Select</option>';
        foreach ($utility_head_dropdown_data as $row) {
            $utility_head_dropdown .= '<option value="' . $row->hou_code . '">' . $row->hou_title . ' - (' . $row->hou_code . ')</option>';
        }

        $utility_type_dropdown_data = DB::table('um_utility_type')->select('*')->where('assign_company', $assign_company)->where('status', 'Active')->get();

        $utility_type_dropdown = '';
        $utility_type_dropdown .= '<option value="">Select</option>';
        foreach ($utility_type_dropdown_data as $row) {
            $utility_type_dropdown .= '<option value="' . $row->utility_type_code . '">' . $row->utility_type_name . ' - (' . $row->utility_type_code . ')</option>';
        }

        $check_duplicate = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and assign_utility_type='" . $assign_utility_type . "' and utility_group_code='" . $utility_group_code . "' or utility_group_name='" . $utility_group_name . "' and assign_utility_head='" . $assign_utility_head . "'");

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
                'utility_head_dropdown' => $utility_head_dropdown,
                'utility_type_dropdown' => $utility_type_dropdown,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function getutilityheadbyid_forutilitygroup(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $utility_group_code = strtoupper($input['utility_group_code']);
        $utility_group_name = strtoupper($input['utility_group_name']);

        $get_utility_head = DB::select("select * from um_utility_head where assign_company='" . $assign_company . "'");

        // dd($get_utility_head);

        if ($get_utility_head) {

            $utility_head_title = $get_utility_head[0]->hou_title;
        } else {

            $utility_head_title = "";
        }

        $check_duplicate = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and assign_utility_type='" . $assign_utility_type . "' and utility_group_code='" . $utility_group_code . "' or utility_group_name='" . $utility_group_name . "' and assign_utility_head='" . $assign_utility_head . "'");


        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_head_title' => $utility_head_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }


    public function getutilitytypebyid_forutilitygroup(Request $request)
    {
        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $utility_group_code = strtoupper($input['utility_group_code']);
        $utility_group_name = strtoupper($input['utility_group_name']);

        $get_utility_type = DB::select("select * from um_utility_type where assign_company='" . $assign_company . "' and utility_type_code='" . $assign_utility_type . "'");

        if ($get_utility_type) {

            $utility_type_title = $get_utility_type[0]->utility_type_name;
        } else {

            $utility_type_title = "";
        }

        $check_duplicate = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and assign_utility_type='" . $assign_utility_type . "' and utility_group_code='" . $utility_group_code . "' or utility_group_name='" . $utility_group_name . "' and assign_utility_head='" . $assign_utility_head . "'");

        if ($check_duplicate) {

            $duplicate_error = 1;
        } else {

            $duplicate_error = 0;
        }

        //  Check Duplicate
        $output = [
            'response' =>
            [
                'utility_type_title' => $utility_type_title,
                'duplicate_error' => $duplicate_error,
            ],
        ];

        return response()->json($output);
    }

    public function checkduplicatedata_for_utilitygroup(Request $request)
    {

        $input = $request->all();
        $assign_company = strtoupper($input['assign_company']);
        $assign_utility_type = strtoupper($input['assign_utility_type']);
        $assign_utility_head = strtoupper($input['assign_utility_head']);
        $utility_group_code = strtoupper($input['utility_group_code']);
        $utility_group_name = strtoupper($input['utility_group_name']);

        $check_duplicate = DB::select("select * from um_utility_group where assign_company='" . $assign_company . "' and assign_utility_type='" . $assign_utility_type . "' and utility_group_code='" . $utility_group_code . "' or utility_group_name='" . $utility_group_name . "' and assign_utility_head='" . $assign_utility_head . "'");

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




    //*************************************** Utility Group End ***************************************//

}

<?php

namespace App\Http\Controllers\Accounts\FinanceManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\Accounts\Finance\FinancialYear;
use App\Models\Accounts\Finance\FinancialYearCloseOpen;
use App\Models\Accounts\Finance\FinancialYearMonthRange;
use Redirect;

class financialYearController extends Controller
{
    //////////////      CREATE FINANCIAL YEAR        \\\\\\\\\\\\\\\\


    public function financial_yearList()
    {
        $data_list = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.financial_year.financial_year.list', compact('data_list'));
    }

    public function financial_yearCreate()
    {
        $data_list = DB::table('acc_financial_year')->where('status', 'Active')->orderby('id', 'DESC')->get();
        return view('accounts.finance.financial_year.financial_year.create', compact('data_list'));
    }

    public function financial_yearStore(Request $request)
    {
        // Validation 
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'financial_year' => 'required'
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'financial_year.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');

        $data = $request->all();

        $save_data = FinancialYear::create(
            [
                'company_code' => strtoupper($data['company_code']),
                'financial_year_code' => strtoupper($data['financial_year_code']),
                'financial_year' => strtoupper($data['financial_year']),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/financialyear/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forfinancial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $financial_year = strtoupper($input['financial_year']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_financial_year where company_code='" . $company_code . "' and financial_year='" . $financial_year . "' or financial_year_code='" . $financial_year_code . "'");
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


    public function checkduplicatedata_forfinancial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $financial_year = strtoupper($input['financial_year']);
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_financial_year where company_code='" . $company_code . "' and financial_year='" . $financial_year . "' or financial_year_code='" . $financial_year_code . "'");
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

    public function financial_yearEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_financial_year')->select('*')->where('id', $id)->first();

        return view("accounts.finance.financial_year.financial_year.edit")->with(['data' => $data]);
    }

    public function financial_yearUpdate(Request $request)
    {
        // Validation 
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'financial_year' => 'required'
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'financial_year.required' => 'This Field is Required'
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = FinancialYear::find($id);
        $edit_data->company_code = strtoupper($input['company_code']);
        $edit_data->financial_year_code = strtoupper($input['financial_year_code']);
        $edit_data->financial_year = strtoupper($input['financial_year']);
        $edit_data->updated_by = $userprofile->emp_id;
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/financialyear/list')->with('status', 'Record Updated Successfully');
    }


    //////////////      FINANCIAL YEAR CLOSE / OPEN      \\\\\\\\\\\\\\\\


    public function close_open_financial_yearList()
    {
        $data_list = DB::table('acc_close_open_financial_year')
            ->join('acc_financial_year', 'acc_close_open_financial_year.financial_year_code', '=', 'acc_financial_year.financial_year_code')
            ->select('acc_close_open_financial_year.*', 'acc_financial_year.financial_year as financial_year')
            // ->where('acc_close_open_financial_year.status', 'Active')
            ->orderBy('acc_close_open_financial_year.id', 'DESC')
            ->get();

        return view('accounts.finance.financial_year.close_open_financial_year.list', compact('data_list'));
    }

    public function close_open_financial_yearCreate()
    {
        $data_list = DB::table('acc_close_open_financial_year')
            ->join('acc_financial_year', 'acc_close_open_financial_year.financial_year_code', '=', 'acc_financial_year.financial_year_code')
            ->select('acc_close_open_financial_year.*', 'acc_financial_year.financial_year as financial_year')
            // ->where('acc_close_open_financial_year.status', 'Active')
            ->orderBy('acc_close_open_financial_year.id', 'DESC')
            ->get();

        return view('accounts.finance.financial_year.close_open_financial_year.create', compact('data_list'));
    }

    public function close_open_financial_yearStore(Request $request)
    {
        // Validation 
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'status' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'status.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();
        //    if (!isset($data['status'])) {
        //     $status="Not Active";
        //     }else {
        //     $status="Active";
        //     }

        $save_data = FinancialYearCloseOpen::create(
            [
                'company_code' => strtoupper($data['company_code']),
                'financial_year_code' => strtoupper($data['financial_year_code']),
                'status' => $data['status'],
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/financialyear/copen/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_forclose_open_financial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $financial_year_list = DB::table('acc_financial_year')->where('company_code', $company_code)->where('status', 'Active')->orderby('id', 'desc')->get();

        $financial_year_dropdown = '';
        $financial_year_dropdown .= '<option value="">Select Financial Year</option>';
        foreach ($financial_year_list as $row) {
            $financial_year_dropdown .= '<option value="' . $row->financial_year_code . '">' . $row->financial_year_code . ' - (' . $row->financial_year . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_close_open_financial_year where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "'");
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
                'financial_year_dropdown'     => $financial_year_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function getfinancialyeartitlebyid_forclose_open_financial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $get_financial_year_title = DB::select("select * from acc_financial_year where financial_year_code='" . $financial_year_code . "'");
        if ($get_financial_year_title) {
            $financial_year_title = $get_financial_year_title[0]->financial_year;
        } else {
            $financial_year_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_close_open_financial_year where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'financial_year_title'     => $financial_year_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function close_open_financial_yearEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_close_open_financial_year')->select('*')->where('id', $id)->first();

        return view("accounts.finance.financial_year.close_open_financial_year.edit")->with(['data' => $data]);
    }

    public function close_open_financial_yearUpdate(Request $request)
    {
        // Validation 
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'status' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'status.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = FinancialYearCloseOpen::find($id);
        $edit_data->company_code = strtoupper($input['company_code']);
        $edit_data->financial_year_code = strtoupper($input['financial_year_code']);
        $edit_data->updated_by = $userprofile->emp_id;
        $edit_data->status = $input['status'];
        $edit_data->save();

        return redirect('/acc/financialyear/copen/list')->with('status', 'Record Updated Successfully');
    }



    //////////////      MONTH RANGE FINANCIAL YEAR      \\\\\\\\\\\\\\\\


    public function monthrange_financial_yearList()
    {
        $data_list = DB::table('acc_financialyear_month_range')
            ->join('acc_financial_year', 'acc_financialyear_month_range.financial_year_code', '=', 'acc_financial_year.financial_year_code')
            ->select('acc_financialyear_month_range.*', 'acc_financial_year.financial_year as financial_year')
            // ->where('acc_financialyear_month_range.status', 'Active')
            ->orderBy('acc_financialyear_month_range.id', 'DESC')
            ->get();

        return view('accounts.finance.financial_year.month_range_financial_year.list', compact('data_list'));
    }

    public function monthrange_financial_yearCreate()
    {
        $data_list = DB::table('acc_financialyear_month_range')
            ->join('acc_financial_year', 'acc_financialyear_month_range.financial_year_code', '=', 'acc_financial_year.financial_year_code')
            ->select('acc_financialyear_month_range.*', 'acc_financial_year.financial_year as financial_year')
            // ->where('acc_financialyear_month_range.status', 'Active')
            ->orderBy('acc_financialyear_month_range.id', 'DESC')
            ->get();

        return view('accounts.finance.financial_year.month_range_financial_year.create', compact('data_list'));
    }

    public function monthrange_financial_yearStore(Request $request)
    {
        // Validation 
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'month_range_from' => 'required',
                'month_range_to' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'month_range_from.required' => 'This Field is Required',
                'month_range_to.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $userprofile = $request->session()->get('userinfo');
        $data = $request->all();
        //    if (!isset($data['status'])) {
        //     $status="Not Active";
        //     }else {
        //     $status="Active";
        //     }

        $save_data = FinancialYearMonthRange::create(
            [
                'company_code' => strtoupper($data['company_code']),
                'financial_year_code' => strtoupper($data['financial_year_code']),
                'month_range_from' => date('Y-m-d', strtotime($data['month_range_from'])),
                'month_range_to' => date('Y-m-d', strtotime($data['month_range_to'])),
                'created_by' => $userprofile->emp_id
            ]
        );

        return redirect('/acc/financialyear/monthrange/create')->with('status', 'Record Added Successfully');
    }

    public function getcompanytitlebyid_formonthrange_financial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $month_range_from = $input['month_range_from'];
        $month_range_to = $input['month_range_to'];
        $get_company_title = DB::select("select * from acc_companies where company_code='" . $company_code . "'");
        if ($get_company_title) {
            $company_title = $get_company_title[0]->company_name;
        } else {
            $company_title = "";
        }

        $financial_year_list = DB::table('acc_financial_year')->where('company_code', $company_code)->where('status', 'Active')->orderby('id', 'desc')->get();

        $financial_year_dropdown = '';
        $financial_year_dropdown .= '<option value="">Select Financial Year</option>';
        foreach ($financial_year_list as $row) {
            $financial_year_dropdown .= '<option value="' . $row->financial_year_code . '">' . $row->financial_year_code . ' - (' . $row->financial_year . ')</option>';
        }
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_financialyear_month_range where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and month_range_from='" . $month_range_from . "' and month_range_to='" . $month_range_to . "'");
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
                'financial_year_dropdown'     => $financial_year_dropdown,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }


    public function getfinancialyeartitlebyid_formonthrange_financial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $month_range_from = $input['month_range_from'];
        $month_range_to = $input['month_range_to'];

        $get_financial_year_title = DB::select("select * from acc_financial_year where financial_year_code='" . $financial_year_code . "'");
        if ($get_financial_year_title) {
            $financial_year_title = $get_financial_year_title[0]->financial_year;
        } else {
            $financial_year_title = "";
        }

        //  check duplicate
        $check_duplicate = DB::select("select * from acc_financialyear_month_range where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and month_range_from='" . $month_range_from . "' and month_range_to='" . $month_range_to . "'");
        if ($check_duplicate) {
            $duplicate_error = 1;
        } else {
            $duplicate_error = 0;
        }
        //  check duplicate

        $output = [
            'response' =>
            [
                'financial_year_title'     => $financial_year_title,
                'duplicate_error'     => $duplicate_error,
            ],
        ];


        return response()->json($output);
    }

    public function checkduplicatedata_formonthrange_financial_year(Request $request)
    {
        $input = $request->all();
        $company_code = strtoupper($input['company_code']);
        $financial_year_code = strtoupper($input['financial_year_code']);
        $month_range_from = $input['month_range_from'];
        $month_range_to = $input['month_range_to'];
        //  check duplicate
        $check_duplicate = DB::select("select * from acc_financialyear_month_range where company_code='" . $company_code . "' and financial_year_code='" . $financial_year_code . "' and month_range_from='" . $month_range_from . "' and month_range_to='" . $month_range_to . "'");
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


    public function monthrange_financial_yearEdit(Request $request)
    {

        $input = $request->all();
        $id = base64_decode($input['id']);

        $data = DB::table('acc_financialyear_month_range')->select('*')->where('id', $id)->first();

        return view("accounts.finance.financial_year.month_range_financial_year.edit")->with(['data' => $data]);
    }

    public function monthrange_financial_yearUpdate(Request $request)
    {
        // Validation 
        $validator = Validator::make(
            $request->all(),
            [
                'company_code' => 'required',
                'financial_year_code' => 'required',
                'month_range_from' => 'required',
                'month_range_to' => 'required',
            ],
            [
                'company_code.required' => 'This Field is Required',
                'financial_year_code.required' => 'This Field is Required',
                'month_range_from.required' => 'This Field is Required',
                'month_range_to.required' => 'This Field is Required',
            ]
        );

        // Return the message
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }

        $input = $request->all();
        $id = base64_decode($input['id']);
        $userprofile = $request->session()->get('userinfo');

        $edit_data = FinancialYearMonthRange::find($id);
        $edit_data->company_code = strtoupper($input['company_code']);
        $edit_data->financial_year_code = strtoupper($input['financial_year_code']);
        $edit_data->updated_by = $userprofile->emp_id;
        $edit_data->month_range_from = date('Y-m-d', strtotime($input['month_range_from']));
        $edit_data->month_range_to = date('Y-m-d', strtotime($input['month_range_to']));
        if (!isset($input['status'])) {
            $edit_data->status = "Not Active";
        } else {
            $edit_data->status = "Active";
        }
        $edit_data->save();

        return redirect('/acc/financialyear/monthrange/list')->with('status', 'Record Updated Successfully');
    }

    public function account_trial_balance_sample_for_cfy(Request $request)
    {

        $data_list = [];
        if (isset($request->submitbtn)) {
        }

        return view('accounts.finance.financial_year.account_trial_balance_sample_for_cfy.reports', compact('data_list'));
    }
    public function account_trial_balance_sample_for_cfy_pdf(Request $request)
    {
        //    $student_id=decrypt($id);
        dd($request);
        $fee_ledger_list = DB::select("select transaction_Date,transaction_id,voucher_type,narration,
       offer_type,
       semester_id,
       (select semester_name from semesters where semester_id=a.semester_id)
       as class,
       detail_account_id,
       (select detail_account_title from detail_chart_of_accounts
       where detail_account_id=a.detail_account_id) as account,
       dr,
       cr,
       sum(nvl(dr,0)-nvl(cr,0)) over (order by transaction_date,
       semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr) as balance
       from student_ledger a
       where student_id='$student_id' and offer_Type is null
       and '$student_id' is not null
       order by transaction_Date,semester_id,transaction_id,detail_account_id,narration,offer_type,dr,cr");

        $course_data_list = DB::select("select * from student_course_registeration where student_id='" . $student_id . "' order by trans_date,semester_id,transaction_id,detail_account_id");

        //Trial
        //Get Student Data
        //Get Student Data
        // set document information
        //AR
        //***SET HEADER***
        $userprofile = session()->get('userinfo');
        $login_username = $userprofile->emp_name;
        $data = DB::table('students_enrollment_report')->where('student_id', $student_id)->first();
        PDF::setHeaderCallback(function ($pdf) use ($data, $login_username) {

            PDF::SetFont('times', '', 9);
            PDF::Text(145, 43, "From the Desk of");
            PDF::SetFont('times', 'B', 9);
            PDF::Text(169, 43, $login_username);
            // Set font
            $userutl = url("/assets/images/payslip-logo.jpg");
            PDF::Image($userutl, 48, 0, 20, 20, 'JPG', '', 'T', false, 0, '', false, false, 0, false, false, false);
            PDF::SetXY(0, 0);

            PDF::SetFont('times', '', 18);
            PDF::Text(67, 3, "HAMDARD UNIVERSITY");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 10, "" . $data->project . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 14, "" . $data->faculty . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(67, 18, "" . $data->program . "");

            PDF::SetFont('times', '', 13);
            PDF::Text(82, 24, "Student Fee Ledger");
            PDF::line(82, 30, 120, 30);

            PDF::SetFont('times', '', 10);
            PDF::Text(1, 33, "Enrollment No: " . $data->reg_no . "");

            PDF::SetFont('times', '', 10);
            PDF::Text(1, 38, "Student ID:       " . $data->student_id . " ");

            PDF::SetFont('times', '', 10);
            if ($data->gender == "Female") {
                PDF::Text(1, 43, "Student Name:  " . $data->student_name . " D/O " . $data->father_name . "");
            } else {
                PDF::Text(1, 43, "Student Name:  " . $data->student_name . " S/O " . $data->father_name . "");
            }




            $PgNo = "Page " . PDF::getAliasNumPage() . " of " . PDF::getAliasNbPages();
            PDF::SetFont('times', '', 9);
            PDF::Text(180, 2, " " . $PgNo . " ");

            PDF::SetFont('times', '', 9);
            PDF::Text(180, 6, " " . date('D d M Y') . "");

            PDF::SetFont('times', '', 9);
            PDF::Text(182, 10, "(" . date('h:m a') . ")");

            $style2 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
            PDF::line(1, 51, 209, 51, $style2);

            PDF::SetFont('times', '', 8);

            $tbl = '<table>
       <tr>
       <th align="start">TransDate</th>
       <th align="start">TransID</th>
       <th align="start">Account</th>
       <th align="start">Semester</th>
       <th align="start">Narration</th>
       <th align="center">Dr</th>
       <th align="center">Cr</th>
       <th align="end">Balance</th>
       </tr> <tr> <td></td></tr>';

            $pdf->SetXY(5, 60);
            $pdf->writeHTMLCell(210, 8, 5, 52, $tbl, 0, 0, 0, true, 'C', true);

            $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
            PDF::line(1, 56, 215, 56, $style3);
            // Set font

            $pdf->SetY(-500);
            $pdf->SetFont('helvetica', 'I', 8);
            PDF::Cell(517, 1, 'Page ' . $pdf->getAliasNumPage() . '/' . $pdf->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        });

        //***SET Footer***
        PDF::setFooterCallback(function ($pdf) {

            // Position at 15 mm from bottom
            $pdf->SetY(-15);
            // Set font
            $pdf->SetFont('helvetica', 'I', 8);
            // Page number
            $style28 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(5, 285, 40, 285, $style28);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(11, 287, "Checked By");

            $style29 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(65, 285, 100, 285, $style29);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(73, 287, "Prepared By");

            $style31 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(125, 285, 160, 285, $style31);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(135, 287, "Verified By");

            $style16 = array('width' => 0.3, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0));
            PDF::line(175, 285, 209, 285, $style16);

            PDF::SetFont('helvetica', 'R', 9);
            PDF::Text(190, 287, "Auditor");
        });
        //AR
        PDF::SetAuthor('HAMDARD UNIVERSITY');
        PDF::SetTitle('Student Fee Ledger');
        PDF::SetSubject('Student Fee Ledger');
        PDF::SetKeywords('TCPDF, PDF, example, test, guide');

        // set margins
        PDF::SetMargins(24, 60);
        // set auto page breaks
        PDF::SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        PDF::setImageScale(PDF_IMAGE_SCALE_RATIO);
        PDF::AddPage();

        PDF::SetFont('times', '', 8);

        $tbl = '<table>';

        $style3 = array('width' => 0.1, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(0, 0, 0));
        PDF::line(1, 56, 215, 56, $style3);
        $dr_total = 0;
        $cr_total = 0;
        $balance_total = 0;
        $std_balance = 0;
        $balance_total = 0;
        $dr_cr = "";

        $after_loop = 0;
        // For Fee Ledger
        foreach ($fee_ledger_list as $key => $item) {
            $after_loop = $key + 1;
            //Get Semester Name
            if (isset($item->semester_id)) {
                $get_semester_data = DB::table('semesters')->where('semester_id', $item->semester_id)->first();
                $semester_name = $get_semester_data->semester_name;
            } else {
                $semester_name = "";
            }
            //Get Semester Name
            if ($item->balance < 0) {
                $dr_cr = "Cr";
            } else {
                $dr_cr = "Dr";
            }
            $balance = abs($item->balance);
            $tbl .= '<tr>';
            $tbl .= '<td align="start">' . date('d-M-y', strtotime($item->transaction_date)) . '</td>';
            $tbl .= '<td align="start">' . $item->transaction_id . '</td>';
            $tbl .= '<td align="start">' . $item->account . '</td>';
            $tbl .= ' <td align="start">' . $semester_name . '</td>';
            $tbl .= ' <td align="start">' . $item->narration . '</td>';
            $tbl .= '<td align="center">' . number_format($item->dr) . '</td>';
            $tbl .= '<td align="center">' . number_format($item->cr) . '</td>';
            $tbl .= '<td align="end">' . number_format($balance) . ' &nbsp;&nbsp;&nbsp;&nbsp;' . $dr_cr . '</td>';
            $tbl .= '</tr>';
            $dr_total += $item->dr;
            $cr_total += $item->cr;
            $balance_total = $balance;
            $balance_total = $balance;

            $tbl .= '<tr><td colspan="8" style="height: 15px;"></td></tr>';
        }

        // For Fee Ledger

        // FOR Course
        foreach ($course_data_list as $key => $item) {
            $after_loop += $key;
            if (isset($item->offer_no)) {
                $get_course_id = DB::table('course_offering_detail')->where('offer_no', $item->offer_no)->first();
                $course_id = $get_course_id->course_id;
                if (isset($course_id)) {
                    $get_course_title = DB::table('courses')->where('course_id', $course_id)->first();
                    $course_title = $get_course_title->course_title;
                } else {
                    $course_title = "";
                }
            } else {
                $course_id = "";
            }
            //Get Semester Name
            if (isset($item->semester_id)) {
                $get_semester_data = DB::table('semesters')->where('semester_id', $item->semester_id)->first();
                $semester_name = $get_semester_data->semester_name;
            } else {
                $semester_name = "";
            }
            //Get Semester Name
            $balance_total -= $item->amount;

            if ($balance_total < 0) {
                $dr_cr = "Cr";
            } else {
                $dr_cr = "Dr";
            }

            if (isset($item->detail_account_id)) {
                $detail_account_get = DB::table('detail_chart_of_accounts')->where('detail_account_id', $item->detail_account_id)->first();
                $detail_account_title = $detail_account_get->detail_account_title;
            } else {
                $detail_account_title = "";
            }
            $balance = abs($balance_total);
            $tbl .= '<tr>';
            $tbl .= '<td align="start">' . date('d-M-y', strtotime($item->trans_date)) . '</td>';
            $tbl .= '<td align="start">' . $item->transaction_id . '</td>';
            $tbl .= '<td align="start">' . $detail_account_title . '</td>';
            $tbl .= ' <td align="start">' . $semester_name . '</td>';
            $tbl .= ' <td align="start">' . $course_title . '</td>';
            $tbl .= '<td align="center">' . number_format($item->amount) . '</td>';
            $tbl .= '<td align="center"></td>';
            $tbl .= '<td align="end">' . number_format($balance) . ' &nbsp;&nbsp;&nbsp;&nbsp;' . $dr_cr . '</td>';
            $tbl .= '</tr>';

            $dr_total += $item->amount;
            // $balance_total = $balance;
            $tbl .= '<tr><td colspan="8" style="height: 15px;"></td></tr>';
        }
        // FOR Course

        $tbl .= '<tr>';
        $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>Total:</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;"></td>';
        $tbl .= '<td align="center" colspan="" style="border-top: 1px solid black;"><strong>' . number_format($dr_total) . '</strong></td>';
        $tbl .= '<td align="center" style="border-top: 1px solid black;"><strong>' . number_format($cr_total) . '</strong></td>';
        $tbl .= '<td align="start" style="border-top: 1px solid black;"><strong>' . number_format($balance_total) . '</strong></td>';
        $tbl .= '</tr>';

        $tbl .= '</table>';

        PDF::SetXY(5, 60);
        PDF::writeHTMLCell(210, 8, 5, 60, $tbl, 0, 0, 0, true, 'C', true);

        PDF::Output('Fee_Ledger-' . $student_id . '.pdf', 'I');
        // Trial
    }

    public function lockFinancialYearForm()
    {
        $lockFinancialYearForm = DB::table('lock_packages_and_transactions')->select('*')->first();
        // dd($lockFinancialYearForm);

        return view("accounts.finance.lock_financial_year.lock_financial_year")->with(['lockFinancialYearForm' => $lockFinancialYearForm]);
    }

    public function lockFinancialYearSubmit(Request $request)
    {
        // dd($request->all());
        // Validate the incoming request
        $userProfile = $request->session()->get('userinfo');

        $lockDate = date('Y-m-d', strtotime($request->lock_date));
        DB::table('lock_packages_and_transactions')->update([
            'lock_date' => $lockDate,
            // 'created_at' => now(), // Optional: Track when the record was created
        ]);

        return response()->json(['status' => true, 'message' => 'Financial Year Locked Successfully.']);
    }
}

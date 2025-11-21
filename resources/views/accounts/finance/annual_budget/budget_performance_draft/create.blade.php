@extends('layout.finance_main')
@section('title', 'Capital Expenditure Budget Performance')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        .t-Region-headerItems--title h2 {
            border-bottom-right-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
            width: 100%;
            font-size: 1.0rem;
            font-weight: 500;
            line-height: 2.4rem;
            display: flex;
            align-items: center;
        }

        span.select2.select2-container.select2-container--default.select2-container--above.select2-container--focus {
            width: 518.312px;
        }

        .font-weight-bold {
            font-weight: 600 !important;
        }

        .dataTables_scrollHeadInner table {
            width: 100% !important;
            max-width: 100% !important;
        }


        #example23_filter input.form-control.form-control-sm {
            border: 1px solid black;
        }

        table#example23 {
            width: 100% !important;
        }

        .dataTables_scrollHeadInner {
            width: 100% !important;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .logo {
            position: absolute;
            margin-left: 10px;
            margin-top: -35px !important;
        }

        .title {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }

        .title div {
            text-align: center;
            display: flex;
            flex-direction: column;
            margin-top: -2px;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            justify-content: space-between;
            margin-top: 8px;
            font-size: 9px;
        }

        .title2 {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 20px;
        }

        .subtitle {
            font-weight: 300;
            font-size: 12px;
        }

        .sub-subtitle {
            font-weight: 300;
            font-size: 11px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
            margin-top: 10px;
            font-size: 10px;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 10px;
        }

        .info-grid div:last-child {
            margin-top: 25px;
            font-size: 10px;
        }

        .table-container {
            overflow: hidden;
            text-align: center;
            width: 100%;
            font-size: 10px;
            margin-top: 2px;
            margin-left: 2px;
            margin-right: 2px
        }

        .table-container th {
            border: 1px solid black;
            padding: 3px;
            font-size: 9px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 9px;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 9px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
            margin-left: 20px;
            margin-right: 20px;
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            margin-top: 5px;
        }

        .remarks {
            margin-top: 20px;
            font-size: 9px;
        }

        .remarks-p {
            border: 1px solid #000;
            padding: 10px;
            font-size: 9px;
            margin-top: 5px;
        }

        .border {
            border: 1px solid #000;
        }

        th {
            font-size: 15px !important;
            font-weight: 500;
        }

        td {
            font-size: 15px !important;
            font-weight: 500;
        }
    </style>

    {{-- <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="#">@yield('title') </a></li>
                </ol>
            </div>
        </div>
    </div> --}}

    <div class="row">
        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
            <div class="card">

                <div class="card-body">
                    <div class="p-3">
                        {{-- <h2 class="text-center title">HAMDARD UNIVERSITY</h2> --}}
                        <h4 class="text-center title font-weight-bold">@yield('title') </h4>
                    </div>

                    <div class="">
                        <form action="{{ url('acc/budget-performance/create') }}" method="GET">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select class="form-select form-control select2" id="comp_code" name="company_code">
                                        <option value="">--- Choose Company ---</option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                @if ($r_comp_code == $val->company_code) selected @endif>{{ $val->company_code }}
                                                ({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded">
                                {{-- <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #16365c;">Budget Year</h6>
                                </div> --}}
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Financial / Budget Year:</h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        @php
                                            $years = DB::table('acc_financial_year')->where('status', 'Active')
                                                ->orderby('id', 'desc')->get();
                                            $userprofile = session()->get('userinfo');
                                            $login_userid = $userprofile->emp_id;
                                            $get_emp_data = DB::table('employees')
                                                ->where('emp_id', $login_userid)
                                                ->first();

                                            if (in_array($login_userid, [1002899, 1005211])) {
                                                $institutes = DB::table('acc_institute')->select('*')->get();
                                            } else {
                                                $institutes = DB::table('acc_institute')->select('*')
                                                    ->where('institute_code', $get_emp_data->ums_institute)->get();
                                            }
                                        @endphp
                                        <select name="budget_year" id="budget_year"
                                            class="form-control form_wrapper select2" required>
                                            <option value="" selected>Select Financial Year</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year->financial_year_code }}"
                                                    @if ($budget_year == $year->financial_year_code) selected @endif>
                                                    {{ $year->financial_year_code }} -
                                                    {{ $year->financial_year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">From Date :</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="from_date" class="form-control"
                                                style="height: 32px !important;"
                                                value="{{ date('Y-m-d', strtotime($from_date)) }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">To Date :</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="to_date" class="form-control"
                                                style="height: 32px !important;"
                                                value="{{ date('Y-m-d', strtotime($to_date)) }}">
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="row mb-2 align-items-center">
                                <div class="col-sm-2">
                                    <button type="submit" class="btn btn-dark btn-lg" name="submitbtn" value="submit">
                                        Go
                                    </button>
                                </div>
                            </div>

                        </form>

                        <div class="row mb-3">
                            <div class="col-md-2 d-flex align-items-center">
                                <form action="{{ route('budgetperformace-perf-projection-pdf') }}" method="GET"
                                    target="_blank">
                                    <input type="hidden" name="pdf_report_institute_id"
                                        value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                    <input type="hidden" name="pdf_report_department_id"
                                        value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                    <input type="hidden" name="pdf_report_budget_year"
                                        value="{{ $budget_year != null ? $budget_year : '' }}">
                                    <input type="hidden" name="pdf_report_from_date"
                                        value="{{ $from_date != null ? $from_date : '' }}">
                                    <input type="hidden" name="pdf_report_to_date"
                                        value="{{ $to_date != null ? $to_date : '' }}">

                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF</button>
                                </form>
                            </div>
                        </div>

                        @php

                            $budgetYear = $budget_year != null ? $budget_year : '';
                            $th_rowspan = count($budget_group_account_listing);
                        @endphp

                        <form action="{{ route('budgetperformace-store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="institute_code"
                                value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                            <input type="hidden" name="budget_year"
                                value="{{ $budget_year != null ? $budget_year : '' }}">
                            <input type="hidden" name="company_code_1"
                                value="{{ $r_comp_code != null ? $r_comp_code : '' }}">
                            <input type="hidden" name="department_code"
                                value="{{ $r_department_id != null ? $r_department_id : '' }}">

                            <input type="hidden" name="from_date_1" value="{{ date('Y-m-d', strtotime($from_date)) }}">
                            <input type="hidden" name="to_date_1" value="{{ date('Y-m-d', strtotime($to_date)) }}">

                            @if ($show_edit == false)
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right"><button type="submit" name="submitbtn"
                                            value="1" class="btn btn-dark ms-3 me-3">Submit</button></div>
                                </div>

                                <table class="table-container">
                                    <thead class="table-head bg-dark fa-1x text-white">
                                        <tr>
                                            <th>Faculties</th>
                                            @php
                                                $get_financial_year_p = \App\Models\User::get_financial_year_detail(
                                                    $budget_year - 1,
                                                );
                                                $get_financial_year = \App\Models\User::get_financial_year_detail(
                                                    $budget_year,
                                                );
                                            @endphp
                                            <th colspan="6" style="text-align: center;">
                                                {{ $get_financial_year_p != null ? $get_financial_year_p : '' }}
                                            </th>
                                            <th colspan="2" style="text-align: center;">
                                                {{ $get_financial_year != null ? $get_financial_year : '' }}</th>
                                        </tr>
                                    </thead>

                                    <thead class="bg-dark fa-1x text-white">
                                        <tr>
                                            <th></th>
                                            <th>Budget</th>
                                            <th>Actual</th>
                                            <th>Projected</th>
                                            <th>Actual+Projected</th>
                                            <th>Surplus/(Deficit)</th>
                                            <th>Budget Utilization in %</th>
                                            <th>Next Year <br>
                                                {{ $get_financial_year }}</th>
                                            <th>Increase / (Decrease)</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($budget_group_account_listing as $key => $item)
                                            @php
                                                $institute = DB::table('acc_institute')
                                                    ->where('institute_code', $item->institute_code)
                                                    ->first();
                                                $facultyCode = $institute ? $institute->faculty_code : null;
                                                $projectCode = $institute ? $institute->project_code : null;

                                                $faculty = DB::table('acc_faculties')
                                                    ->where('faculty_code', $facultyCode)
                                                    ->first();
                                                $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

                                                $project = DB::table('acc_operating_units')
                                                    ->where('project_code', $projectCode)
                                                    ->first();
                                                $projectOld = $project ? $project->old_project_id : null;

                                                $total_show = DB::select(
                                                    "SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance FROM transactions_drcr_ums WHERE
        (project_id='" .
                                                        $projectOld .
                                                        "' or nvl('" .
                                                        $projectOld .
                                                        "',0)=0)
AND (faculty_id='" .
                                                        $facultyOld .
                                                        "' or nvl('" .
                                                        $facultyOld .
                                                        "',0)=0)
        AND TRUNC(transaction_date) between '" .
                                                        date('Y-m-d', strtotime($from_date)) .
                                                        "' and '" .
                                                        date('Y-m-d', strtotime($to_date)) .
                                                        "'",
                                                );
                                                $total_amount = $total_show[0]->balance;

                                                $get_budget_amount = DB::table('proposed_annual_budget_items')
                                                    ->join(
                                                        'proposed_annual_budget',
                                                        'proposed_annual_budget_items.pab_id',
                                                        '=',
                                                        'proposed_annual_budget.id',
                                                    )
                                                    ->where('proposed_annual_budget.budget_year', $budgetYear)
                                                    ->where('proposed_annual_budget.budget_group_acc_code', 'BGCE0001')
                                                    ->where(
                                                        'proposed_annual_budget.institute_code',
                                                        $item->institute_code,
                                                    )
                                                    ->sum('proposed_annual_budget_items.total_budget_amount');

                                                $get_budget_amount_next = DB::table('proposed_annual_budget_items')
                                                    ->join(
                                                        'proposed_annual_budget',
                                                        'proposed_annual_budget_items.pab_id',
                                                        '=',
                                                        'proposed_annual_budget.id',
                                                    )
                                                    ->where('proposed_annual_budget.budget_year', $get_financial_year)
                                                    ->where('proposed_annual_budget.budget_group_acc_code', 'BGCE0001')
                                                    ->where(
                                                        'proposed_annual_budget.institute_code',
                                                        $item->institute_code,
                                                    )
                                                    ->sum('proposed_annual_budget_items.total_budget_amount');

                                                // $total_amount = 0;
                                                $projected_a = $get_budget_amount - $total_amount;
                                                $actualpprojected_a = $total_amount + $projected_a;
                                                $surplus_a = $get_budget_amount - $actualpprojected_a;
                                                if ($get_budget_amount != 0 && $actualpprojected_a != 0) {
                                                    $utilization_a = ($actualpprojected_a / $get_budget_amount) * 100;
                                                } else {
                                                    $utilization_a = 0;
                                                }

                                                if ($get_budget_amount_next != 0 && $total_amount != 0) {
                                                    $increase_d = number_format(
                                                        (($get_budget_amount_next - $total_amount) / $total_amount) *
                                                            100,
                                                    );
                                                } else {
                                                    $increase_d = 0;
                                                }
                                            @endphp

                                            <tr>
                                                <td style="text-align: left">{{ ++$key }}.
                                                    {{ $item->institute_name }}
                                                    <input type="hidden" name="other_expenses_institute[]"
                                                        id="other_expenses_institute_{{ $key }}"
                                                        row_Index="{{ $key }}" row_Index="{{ $key }}"
                                                        value="{{ $item->institute_name }}">
                                                    <input type="hidden" name="other_expenses_detail_group_acc_code[]"
                                                        id="other_expenses_detail_group_acc_code_{{ $key }}"
                                                        row_Index="{{ $key }}"
                                                        value="{{ $item->institute_code }}">
                                                    <input type="hidden" name="from_date_1" id="from_date_1"
                                                        row_Index="{{ $key }}" value="">

                                                    <input type="hidden" name="to_date_1" id="to_date_1"
                                                        row_Index="{{ $key }}" value="">
                                                </td>
                                                <td><input class="other_expenses_budget" type="number"
                                                        name="other_expenses_budget[]"
                                                        id="other_expenses_budget_{{ $key }}"
                                                        row_Index="{{ $key }}"
                                                        value="{{ $get_budget_amount }}">
                                                </td>

                                                <td><input class="other_expenses_actual"
                                                        id="other_expenses_actual_{{ $key }}"
                                                        row_Index="{{ $key }}" type="number"
                                                        name="other_expenses_actual[]" value="{{ $total_amount }}">
                                                </td>
                                                {{-- <td><input type="number" name="other_expenses_audited[]" value="1">
                                                </td> --}}

                                                <td>
                                                    <input class="other_expenses_projected"
                                                        id="other_expenses_projected_{{ $key }}" type="number"
                                                        name="other_expenses_projected[]" row_Index="{{ $key }}"
                                                        value="{{ $projected_a }}">
                                                </td>
                                                <td>
                                                    <input class="other_expenses_actual_projected"
                                                        row_Index="{{ $key }}"
                                                        id="other_expenses_actual_projected_{{ $key }}"
                                                        type="number" name="other_expenses_actual_projected[]"
                                                        value="{{ $actualpprojected_a }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" name="other_expenses_surplus[]"
                                                        id="other_expenses_surplus_{{ $key }}"
                                                        row_Index="{{ $key }}" value="{{ $surplus_a }}"
                                                        readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="other_expenses_utilized[]"
                                                        id="other_expenses_utilized_{{ $key }}"
                                                        row_Index="{{ $key }}" value="{{ $utilization_a }}%"
                                                        readonly>
                                                </td>
                                                <td><input type="number" name="next_year_budget[]"
                                                        row_Index="{{ $key }}"
                                                        id="next_yearbudget_{{ $key }}"
                                                        value="{{ $get_budget_amount_next }}"
                                                        class="other_expenses_actual">
                                                </td>
                                                <td>
                                                    <input type="text" name="increase_decrease[]"
                                                        row_Index="{{ $key }}"
                                                        id="increase_decrease_{{ $key }}"
                                                        class="increase_decrease" value="{{ $increase_d }}%" readonly>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr style="background-color: #333f4f;">
                                            <td style="font-weight:bold;text-align: right;color: white;">Grand Total</td>
                                            <td id="total2" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total3" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total4" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total5" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total6" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td></td>
                                            <td id="total7" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td></td>
                                        </tr>

                                    </tbody>
                                </table>
                            @else
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right"><button type="submit" name="submitbtn"
                                            value="1" class="btn btn-dark ms-3 me-3">Update</button></div>
                                </div>
                                <table class="table-container">
                                    <thead>
                                        <tr>
                                            <th>Faculties</th>
                                            @php
                                                $get_financial_year_p = \App\Models\User::get_financial_year_detail(
                                                    $budget_year - 1,
                                                );
                                                $get_financial_year = \App\Models\User::get_financial_year_detail(
                                                    $budget_year,
                                                );
                                            @endphp
                                            <th colspan="6" style="text-align: center;">
                                                {{ $get_financial_year_p != null ? $get_financial_year_p : '' }}
                                            </th>
                                            <th colspan="2" style="text-align: center;">
                                                {{ $get_financial_year != null ? $get_financial_year : '' }}</th>
                                        </tr>
                                    </thead>

                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Budget</th>
                                            <th>Actual</th>
                                            <th>Projected</th>
                                            <th>Actual+Projected</th>
                                            <th>Surplus/(Deficit)</th>
                                            <th>Budget Utilization in %</th>
                                            <th>Next Year <br>
                                                {{ $get_financial_year }}</th>
                                            <th>Increase / (Decrease)</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($budget_group_account_listing as $key => $item)
                                            @php
                                                $institute = DB::table('acc_institute')
                                                    ->where('institute_code', $item->institute_code)
                                                    ->first();
                                                $facultyCode = $institute ? $institute->faculty_code : null;
                                                $projectCode = $institute ? $institute->project_code : null;

                                                $faculty = DB::table('acc_faculties')
                                                    ->where('faculty_code', $facultyCode)
                                                    ->first();
                                                $facultyOld = $faculty ? $faculty->old_faculty_id1 : null;

                                                $project = DB::table('acc_operating_units')
                                                    ->where('project_code', $projectCode)
                                                    ->first();
                                                $projectOld = $project ? $project->old_project_id : null;

                                                $total_show = DB::select(
                                                    "SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance FROM transactions_drcr_ums WHERE
        (project_id='" .
                                                        $projectOld .
                                                        "' or nvl('" .
                                                        $projectOld .
                                                        "',0)=0)
AND (faculty_id='" .
                                                        $facultyOld .
                                                        "' or nvl('" .
                                                        $facultyOld .
                                                        "',0)=0)
        AND TRUNC(transaction_date) between '" .
                                                        date('Y-m-d', strtotime($from_date)) .
                                                        "' and '" .
                                                        date('Y-m-d', strtotime($to_date)) .
                                                        "'",
                                                );
                                                $total_amount = $total_show[0]->balance;

                                                $get_budget_amount = DB::table('proposed_annual_budget_items')
                                                    ->join(
                                                        'proposed_annual_budget',
                                                        'proposed_annual_budget_items.pab_id',
                                                        '=',
                                                        'proposed_annual_budget.id',
                                                    )
                                                    ->where('proposed_annual_budget.budget_year', $budgetYear)
                                                    ->where('proposed_annual_budget.budget_group_acc_code', 'BGCE0001')
                                                    ->where(
                                                        'proposed_annual_budget.institute_code',
                                                        $item->institute_code,
                                                    )
                                                    ->sum('proposed_annual_budget_items.total_budget_amount');

                                                $get_budget_amount_next = DB::table('proposed_annual_budget_items')
                                                    ->join(
                                                        'proposed_annual_budget',
                                                        'proposed_annual_budget_items.pab_id',
                                                        '=',
                                                        'proposed_annual_budget.id',
                                                    )
                                                    ->where('proposed_annual_budget.budget_year', '2024-25')
                                                    ->where('proposed_annual_budget.budget_group_acc_code', 'BGCE0001')
                                                    ->where(
                                                        'proposed_annual_budget.institute_code',
                                                        $item->institute_code,
                                                    )
                                                    ->sum('proposed_annual_budget_items.total_budget_amount');

                                                // $total_amount = 0;
                                                $projected_a = $get_budget_amount - $total_amount;
                                                $actualpprojected_a = $total_amount + $projected_a;
                                                $surplus_a = $get_budget_amount - $actualpprojected_a;
                                                if ($get_budget_amount != 0 && $actualpprojected_a != 0) {
                                                    $utilization_a = ($actualpprojected_a / $get_budget_amount) * 100;
                                                } else {
                                                    $utilization_a = 0;
                                                }

                                                if ($get_budget_amount_next != 0 && $total_amount != 0) {
                                                    $increase_d = number_format(
                                                        (($get_budget_amount_next - $total_amount) / $total_amount) *
                                                            100,
                                                    );
                                                } else {
                                                    $increase_d = 0;
                                                }
                                            @endphp

                                            <tr>
                                                <td style="text-align: left">{{ ++$key }}.
                                                    {{ $item->institute_name }}
                                                    <input type="hidden" name="other_expenses_institute[]"
                                                        id="other_expenses_institute_{{ $key }}"
                                                        row_Index="{{ $key }}" row_Index="{{ $key }}"
                                                        value="{{ $item->institute_name }}">
                                                    <input type="hidden" name="other_expenses_detail_group_acc_code[]"
                                                        id="other_expenses_detail_group_acc_code_{{ $key }}"
                                                        row_Index="{{ $key }}"
                                                        value="{{ $item->institute_code }}">
                                                    <input type="hidden" name="from_date_1" id="from_date_1"
                                                        row_Index="{{ $key }}" value="">

                                                    <input type="hidden" name="to_date_1" id="to_date_1"
                                                        row_Index="{{ $key }}" value="">
                                                </td>
                                                <td><input class="other_expenses_budget" type="number"
                                                        name="other_expenses_budget[]"
                                                        id="other_expenses_budget_{{ $key }}"
                                                        row_Index="{{ $key }}"
                                                        value="{{ $get_budget_amount }}">
                                                </td>
                                                <td><input class="other_expenses_actual"
                                                        id="other_expenses_actual_{{ $key }}"
                                                        row_Index="{{ $key }}" type="number"
                                                        name="other_expenses_actual[]" value="{{ $total_amount }}">
                                                </td>
                                                {{-- <td><input type="number" name="other_expenses_audited[]" value="1">
                                                </td> --}}

                                                <td>
                                                    <input class="other_expenses_projected"
                                                        id="other_expenses_projected_{{ $key }}" type="number"
                                                        name="other_expenses_projected[]" row_Index="{{ $key }}"
                                                        value="{{ $projected_a }}">
                                                </td>
                                                <td>
                                                    <input class="other_expenses_actual_projected"
                                                        row_Index="{{ $key }}"
                                                        id="other_expenses_actual_projected_{{ $key }}"
                                                        type="number" name="other_expenses_actual_projected[]"
                                                        value="{{ $actualpprojected_a }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" name="other_expenses_surplus[]"
                                                        id="other_expenses_surplus_{{ $key }}"
                                                        row_Index="{{ $key }}" value="{{ $surplus_a }}"
                                                        readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="other_expenses_utilized[]"
                                                        id="other_expenses_utilized_{{ $key }}"
                                                        row_Index="{{ $key }}" value="{{ $utilization_a }}%"
                                                        readonly>
                                                </td>
                                                <td><input type="number" name="next_year_budget[]"
                                                        row_Index="{{ $key }}"
                                                        id="next_yearbudget_{{ $key }}"
                                                        value="{{ $get_budget_amount_next }}"
                                                        class="other_expenses_actual">
                                                </td>
                                                <td>
                                                    <input type="text" name="increase_decrease[]"
                                                        row_Index="{{ $key }}"
                                                        id="increase_decrease_{{ $key }}"
                                                        class="increase_decrease" value="{{ $increase_d }}%" readonly>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr style="background-color: #333f4f;">
                                            <td style="font-weight:bold;text-align: right;color: white;">Grand Total</td>
                                            <td id="total2" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total3" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total4" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total5" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total6" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td></td>
                                            <td id="total7" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td></td>
                                        </tr>

                                    </tbody>
                                </table>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    
    <script>
        $(document).on('keyup',
            '.other_expenses_actual ,.other_expenses_budget,.other_expenses_actual',
            function() {

                var index = $(this).attr('row_index');
                var budget = parseFloat($(`#other_expenses_budget_${index}`).val()) || 0;
                var actual = parseFloat($(`#other_expenses_actual_${index}`).val()) || 0;

                var budgettotal = budget - actual;
                $(`#other_expenses_projected_${index}`).val(budgettotal);

                var actual = parseFloat($(`#other_expenses_actual_${index}`).val()) || 0;
                var projected = parseFloat($(`#other_expenses_projected_${index}`).val()) || 0;

                var actualtotal = actual + projected;
                $(`#other_expenses_actual_projected_${index}`).val(actualtotal);

                var budget = parseFloat($(`#other_expenses_budget_${index}`).val()) || 0;

                var surftotal = budget - actualtotal;
                $(`#other_expenses_surplus_${index}`).val(surftotal);
                var budget = parseFloat($(`#other_expenses_budget_${index}`).val()) || 0;

                var actual = parseFloat($(`#other_expenses_actual_${index}`).val()) || 0;
                var utitotal = actual ? Math.round(actual / budget * 100) : 0;
                $(`#other_expenses_utilized_${index}`).val(`${utitotal}%`);

                var next_yearb = parseFloat($(`#next_yearbudget_${index}`).val()) || 0;
                var increase_decrease = actual ? Math.round((next_yearb - actual) / actual * 100) : 0;
                $(`#increase_decrease_${index}`).val(`${increase_decrease}%`);
            });

        $(document).on('keyup',
            '.other_expenses_projected',
            function() {

                var index = $(this).attr('row_index');
                var budget = parseFloat($(`#other_expenses_budget_${index}`).val()) || 0;
                var actual = parseFloat($(`#other_expenses_actual_${index}`).val()) || 0;

                var actual = parseFloat($(`#other_expenses_actual_${index}`).val()) || 0;
                var projected = parseFloat($(`#other_expenses_projected_${index}`).val()) || 0;

                var actualtotal = actual + projected;
                $(`#other_expenses_actual_projected_${index}`).val(actualtotal);

                var budget = parseFloat($(`#other_expenses_budget_${index}`).val()) || 0;

                var surftotal = budget - actualtotal;
                $(`#other_expenses_surplus_${index}`).val(surftotal);
                var budget = parseFloat($(`#other_expenses_budget_${index}`).val()) || 0;

                var actual = parseFloat($(`#other_expenses_actual_${index}`).val()) || 0;
                var utitotal = actual ? Math.round(actual / budget * 100) : 0;
                $(`#other_expenses_utilized_${index}`).val(`${utitotal}%`);

                var next_yearb = parseFloat($(`#next_yearbudget_${index}`).val()) || 0;
                var increase_decrease = actual ? Math.round((next_yearb - actual) / actual * 100) : 0;
                $(`#increase_decrease_${index}`).val(`${increase_decrease}%`);
            });


        $(document).ready(function() {

            $("#check_date").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });

            $('#comp_code').change(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var companyAccId = $(this).val();
                if (companyAccId == '') {
                    $("#c_name").val('');
                }
                $.ajax({
                    url: "{{ url('/acc/company/name') }}",
                    method: "POST",
                    data: {
                        'companyAccId': companyAccId
                    },
                    success: function(data) {
                        $("#project_code").html(data.oUnit);
                        $("#faculty_code").html(data.faculty);
                        $("#dg_code").html(data.dept_group);
                        $("#i_code").html(data.institute);
                        $("#dept_code").html(data.dept);
                        $("#gl_accounts_code").html(data.gl_accounts);
                    }
                });
            });


            $('#gl_accounts_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var gl_acc_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/reports/getsubgl') }}",
                    method: "POST",
                    data: {
                        'gl_acc_code': gl_acc_code
                    },
                    success: function(data) {
                        $("#sub_gl_accounts_code").html(data.sub_gl_accounts);
                    }
                });
            });


            $('#project_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var p_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/reports/getinstitutebyproject') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $("#i_code").html(data.institute);
                    }
                });
            });


            $('#faculty_code').change(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var f_code = $(this).val();

                $.ajax({
                    url: "{{ url('/acc/reports/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $("#dept_code").html(data.dept);
                    }
                });
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            calculateTotals();

            // Function to calculate totals
            function calculateTotals() {
                // Initialize totals variables
                let total2 = 0,
                    total3 = 0,
                    total4 = 0,
                    total5 = 0,
                    total6 = 0,
                    total7 = 0;

                // Calculate totals for each row
                $('tbody tr').each(function() {
                    let row = $(this);
                    let budget = parseFloat(row.find('input[name^="other_expenses_budget"]').val()) || 0;
                    let actual = parseFloat(row.find('input[name^="other_expenses_actual"]').val()) || 0;
                    let projected = parseFloat(row.find('input[name^="other_expenses_projected"]').val()) ||
                        0;
                    let actualProjected = parseFloat(row.find(
                        'input[name^="other_expenses_actual_projected"]').val()) || 0;
                    let surplus = parseFloat(row.find('input[name^="other_expenses_surplus"]').val()) || 0;
                    let next_year_budget = parseFloat(row.find('input[name^="next_year_budget"]').val()) ||
                        0;

                    // Accumulate totals
                    total2 += budget;
                    total3 += actual;
                    total4 += projected;
                    total5 += actualProjected;
                    total6 += surplus;
                    total7 += next_year_budget;
                });

                // Update totals in the table
                $('#total2').text(total2.toFixed(2));
                $('#total3').text(total3.toFixed(2));
                $('#total4').text(total4.toFixed(2));
                $('#total5').text(total5.toFixed(2));
                $('#total6').text(total6.toFixed(2));
                $('#total7').text(total7.toFixed(2));
            }

            // Bind change event to inputs
            $('input[type="number"]').on('input', function() {
                calculateTotals();
            });
        });
    </script>
    <!-- end - This is for export functionality only -->
    <!-- Include jQuery UI -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize the date picker
            $("#check_month_range_to").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });

            // Trigger the date picker on icon click
            $("#calendar-icon").click(function() {
                $("#check_month_range_to").datepicker("show");
            });

            // Initialize the date picker
            $("#check_month_range_from").datepicker({
                dateFormat: "d-M-y",
                changeMonth: true, // Allow month selection
                changeYear: true, // Allow year selection
            });

            // Trigger the date picker on icon click
            $("#calendar-icon2").click(function() {
                $("#check_month_range_from").datepicker("show");
            });

            var table = $('#example23').DataTable({
                responsive: false,
                scrollY: 'calc(75vh - 200px)',
                scrollX: true,
                fixedHeader: true,
                dom: 'lBfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                buttons: [{
                    extend: 'excel',
                    text: 'Download In Excel',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }]
                // ,order: [[1, 'desc']]
            });

            // Calculate and update Debit and Credit totals
            function updateFooterTotals() {
                var totalDebit = 0;
                var totalCredit = 0;

                table.rows({
                    search: 'applied'
                }).data().each(function(row) {
                    // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"
                    var debitValue = parseFloat(row[5].replace(/,/g, '')) || 0; // Parse and remove commas
                    var creditValue = parseFloat(row[6].replace(/,/g, '')) || 0; // Parse and remove commas

                    totalDebit += debitValue;
                    totalCredit += creditValue;
                });

                // Format the totals for display
                var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                $('.totalDebit').text(formattedTotalDebit);
                $('.totalCredit').text(formattedTotalCredit);
            }
            // Initially calculate and update footer totals
            updateFooterTotals();

            // Re-calculate and update footer totals whenever the table is redrawn
            table.on('draw', function() {
                updateFooterTotals();
            });

        });

        $(document).ready(function() {
            var table2 = $('#example2311').DataTable({
                responsive: false,
                scrollY: 'calc(75vh - 200px)',
                scrollX: true,
                fixedHeader: true,
                dom: 'lBfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All']
                ],
                buttons: [{
                    extend: 'excel',
                    text: 'Download In Excel',
                    exportOptions: {
                        columns: ':visible:not(.no-export)'
                    }
                }],
                order: [
                    [1, 'asc']
                ]
            });

            // Calculate and update Debit and Credit totals
            function updateFooterTotals2() {
                var totalDebit = 0;
                var totalCredit = 0;

                table2.rows({
                    search: 'applied'
                }).data().each(function(row) {
                    // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"
                    var debitValue = parseFloat(row[9].replace(/,/g, '')) || 0; // Parse and remove commas
                    var creditValue = parseFloat(row[10].replace(/,/g, '')) || 0; // Parse and remove commas

                    totalDebit += debitValue;
                    totalCredit += creditValue;
                });

                // Format the totals for display
                var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                $('.totalDebit2').text(formattedTotalDebit);
                $('.totalCredit2').text(formattedTotalCredit);
            }

            // Initially calculate and update footer totals
            updateFooterTotals2();

            // Re-calculate and update footer totals whenever the table is redrawn
            table2.on('draw', function() {
                updateFooterTotals2();
            });
        });
    </script>

@endsection

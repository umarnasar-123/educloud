@extends('layout.finance_main')
@section('title', 'Collection & Disbursements Edit ')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        /* Set the width of the date picker */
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
            /* font-size: 12px; */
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
        .hidden{
            display: none;
        }
        .table-container {
            /* border-collapse: collapse; */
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
            font-weight: 800;
            padding: 3px;
            font-size: 9px;
        }

        .table-container td {
            border: 1px solid black;
            padding: 5px;
            font-size: 9px;
            font-weight: 600;

        }

        input[type="number"],
        input[type="text"] {
            font-weight: 600;
        }

        .table-container tfoot th {
            border: 2px solid black;
            font-size: 9px;
        }

        .signature-container {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
            /* justify-content: space-between;
                                align-items: flex-end; */
            margin-left: 20px;
            margin-right: 20px;

            /* width: 80%; */
        }

        .signature {
            text-align: center;
            width: 30%;
        }

        .signature-name {
            /* font-size: 10px; */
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

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Collection & Disbursements Edit </h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="#">Collection & Disbursements Edit  </a></li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success  d-lg-block m-l-15">
                    <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
            </div>
        </div>
    </div>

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
                        <h4 class="text-center title font-weight-bold">Collection & Disbursements Edit </h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ url('/acc/collectiondisbursements/editheadwise/report') }}" method="GET">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select class="form-select form-control select2" id="comp_code" name="company_code">
                                        <option value="">--- Choose ---</option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                @if ($r_comp_code == $val->company_code) selected @endif>{{ $val->company_code }}
                                                ({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Period Range Row -->
                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #16365c;">Budget Year</h6>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Financial / Budget Year:</h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        @php
                                            $years = DB::table('acc_financial_year')->where('status', 'Active')->get();
                                            $institutes = DB::table('acc_institute')->select('*')->get();
                                        @endphp
                                        <select name="budget_year" id="budget_year"
                                            class="form-control form_wrapper select2" required>
                                            <option value="" selected>Select Financial Year</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year->financial_year }}"
                                                    @if ($budget_year == $year->financial_year) selected @endif>
                                                    {{ $year->financial_year_code }} -
                                                    {{ $year->financial_year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Project Opening Unit Row 2-->
                            <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Budget Group Account</h6>
                                </div>
                                <div class="col-sm-4">
                                    @php
                                        $budget_group_account_listing = DB::table('acc_budget_group_accounts')
                                            ->where('budget_acc_type_code', 'BDAT0003')
                                            ->orderby('budget_group_acc', 'asc')
                                            ->get();
                                    @endphp
                                    <select name="institute_code" id="check_assign_institute"
                                        class="form-control form_wrapper select2" >
                                        <option value=""  selected>Select</option>
                                        @foreach ($budget_group_account_listing as $item)
                                            <option value="{{ $item->budget_group_acc_code }}"
                                                @if ($r_institute_id == $item->budget_group_acc_code) selected @endif>
                                                {{ $item->budget_group_acc }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-1">
                                    
                                </div>
                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Institute Code</h6>
                                </div>
                                <div class="col-sm-3">
                                    @php
                                        $acc_institute = DB::table('acc_institute')
                                            ->get();
                                    @endphp
                                    <select name="institute_code1" id="check_assign_institute1"
                                        class="form-control form_wrapper select2" >
                                        <option value=""  selected>Select</option>
                                        @foreach ($acc_institute as $item)
                                            <option value="{{ $item->institute_code }}"
                                                @if ($r_institute_id1 == $item->institute_code) selected @endif>
                                                {{ $item->institute_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <br>
                                <div class="col-sm-1">
                                   
                                    </div>
                                    <div class="col-sm-1 mt-3">
                                        <h6 class="mb-0 font-weight-bold" for="from_date">From Date:</h6>
                                    </div>
                                    <div class="col-sm-5 mt-3">
                                        <input 
                                            class="form-control" 
                                            type="date" 
                                            value="{{ isset($from_date) ? $from_date : '' }}" 
                                            id="from_date" 
                                            name="from_date" 
                                            required>
                                    </div>
                                    <div class="col-sm-1 mt-3">
                                        <h6 class="mb-0 font-weight-bold" for="to_date">To Date:</h6>
                                    </div>
                                    <div class="col-sm-3 mt-3">
                                        <input 
                                            class="form-control" 
                                            type="date" 
                                            value="{{ isset($to_date) ? $to_date : '' }}" 
                                            id="to_date" 
                                            name="to_date" 
                                            required>
                                    </div>
                                <input type="hidden" name="department_code">
                                {{-- <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Department</h6>
                                </div>
                                <div class="col-sm-4">
                                    @php
                                        $dept = DB::table('acc_department')->get();
                                    @endphp
                                    <select class="form-select form-control select2" id="dept_code" name="department_code">
                                        <option value="">Select</option>
                                        @foreach ($dept as $item)
                                            <option value="{{ $item->department_code }}"
                                                @if ($r_department_id == $item->department_code) selected @endif>
                                                {{ $item->department_name }} - ({{ $item->department_code }})</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                                <!-- Period Range Row -->

                            </div>

                            <div class="row mb-2 align-items-center">
                                <div class="col-sm-2">
                                    <button type="submit" class="btn btn-dark btn-lg" name="submitbtn"
                                        value="submit">Go</button>
                                </div>
                            </div>
                        </form>
                        @php
                            $budgetYear = $budget_year != null ? $budget_year : '';
                            $get_budget_year_name = DB::table('acc_financial_year')
                                ->where('FINANCIAL_YEAR', $budgetYear)
                                ->first();
                            $get_budget_year_name_1 = isset($get_budget_year_name->financial_year)
                                ? $get_budget_year_name->financial_year
                                : '';
                        @endphp


                        @php
                            $budget_group_account_listing = DB::table('acc_budget_group_accounts')
                                ->where('budget_acc_type_code', 'BDAT0003')
                                ->orderby('budget_group_acc', 'asc')
                                ->get();

                            $th_rowspan = count($budget_group_account_listing);
                        @endphp
 <div class="row mb-3">
    <div class="col-md-3 d-flex align-items-center">
        <form action="{{ url('/acc/collectiondisbursements/report/pdf') }}" method="GET"
            target="_blank">
            <input type="hidden" name="pdf_report_institute_id"
                value="{{ $r_institute_id1 != null ? $r_institute_id1 : '' }}">
            <input type="hidden" name="pdf_report_department_id"
                value="{{ $r_department_id != null ? $r_department_id : '' }}">
            <input type="hidden" name="pdf_report_budget_year"
                value="{{ $budget_year != null ? $budget_year : '' }}">
            <input type="hidden" name="pdf_report_from_date"
                value="{{ $from_date != null ? $from_date : '' }}">
            <input type="hidden" name="pdf_report_to_date"
                value="{{ $to_date != null ? $to_date : '' }}">

            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF (Collection
                & Disbursements)</button>
        </form>
    </div>

    <div class="col-md-3 d-flex align-items-center">
        <form action="{{ url('/acc/collectiondisbursements/report/6month/pdf') }}" method="GET"
            target="_blank">
            <input type="hidden" name="pdf_report_institute_id"
                value="{{ $r_institute_id1 != null ? $r_institute_id1 : '' }}">
            <input type="hidden" name="pdf_report_department_id"
                value="{{ $r_department_id != null ? $r_department_id : '' }}">
            <input type="hidden" name="pdf_report_budget_year"
                value="{{ $budget_year != null ? $budget_year : '' }}">
            <input type="hidden" name="pdf_report_from_date"
                value="{{ $from_date != null ? $from_date : '' }}">
            <input type="hidden" name="pdf_report_to_date"
                value="{{ $to_date != null ? $to_date : '' }}">

            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF 6 Month (Collection
                & Disbursements)</button>
        </form>
    </div>

    <div class="col-md-3 d-flex align-items-center">
        <form action="{{ url('/acc/collectiondisbursements/report/top/pdf') }}" method="GET"
            target="_blank">
            <input type="hidden" name="pdf_report_institute_id"
                value="{{ $r_institute_id1 != null ? $r_institute_id1 : '' }}">
            <input type="hidden" name="pdf_report_department_id"
                value="{{ $r_department_id != null ? $r_department_id : '' }}">
            <input type="hidden" name="pdf_report_budget_year"
                value="{{ $budgetYear != null ? $budgetYear : '' }}">
            <input type="hidden" name="pdf_report_from_date"
                value="{{ $from_date != null ? $from_date : '' }}">
            <input type="hidden" name="pdf_report_to_date"
                value="{{ $to_date != null ? $to_date : '' }}">

            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF (Collection
                & Disbursements) Top</button>
        </form>
    </div>


    <div class="col-md-3 d-flex align-items-center">
        <form action="{{ url('/acc/collectiondisbursements/report/top/6month/pdf') }}" method="GET"
            target="_blank">
            <input type="hidden" name="pdf_report_institute_id"
                value="{{ $r_institute_id1 != null ? $r_institute_id1 : '' }}">
            <input type="hidden" name="pdf_report_department_id"
                value="{{ $r_department_id != null ? $r_department_id : '' }}">
            <input type="hidden" name="pdf_report_budget_year"
                value="{{ $budgetYear != null ? $budgetYear : '' }}">
            <input type="hidden" name="pdf_report_from_date"
                value="{{ $from_date != null ? $from_date : '' }}">
            <input type="hidden" name="pdf_report_to_date"
                value="{{ $to_date != null ? $to_date : '' }}">

            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF (Collection
                & Disbursements) 6 Month Top</button>
        </form>
    </div>
    </div>
                        <form action="{{ route('collectiondisbursementsreport-editheadwise-store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="institute_code"
                                value="{{ $r_institute_id1 != null ? $r_institute_id1 : '' }}">
                            <input type="hidden" name="budget_year" value="{{ $budgetYear != null ? $budgetYear : '' }}">
                            <input type="hidden" name="company_code"
                                value="{{ $r_comp_code != null ? $r_comp_code : '' }}">
                            <input type="hidden" name="department_code"
                                value="{{ $r_department_id != null ? $r_department_id : '' }}">
                            <input type="hidden" name="from_date_1" value="{{ date('Y-m-d', strtotime($from_date)) }}">
                            <input type="hidden" name="to_date_1" value="{{ date('Y-m-d', strtotime($to_date)) }}">
                            @if ($show_edit == false)
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right"><button type="submit" name="submitbtn" value="1"
                                            class="btn btn-dark ms-3 me-3">Submit</button></div>
                                </div>



                                <table class="table-container">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Details</th>

                                            <th rowspan="2"><input type="text" value="" name="audited_year">
                                            </th>
                                            <th rowspan="2"><input type="text"
                                                    value="{{ $get_budget_year_name_1 != null ? $get_budget_year_name_1 : '' }}">
                                            </th>
                                            <th colspan="5"><input type="text"
                                                    value="{{ $get_budget_year_name_1 != null ? $get_budget_year_name_1 : '' }}">
                                            </th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Audited</th>
                                            <th>Budget</th>
                                            <th>Actual <br>
                                                {{ date('d-M-Y', strtotime($from_date)) }} to
                                                {{ date('d-M-Y', strtotime($to_date)) }}
                                            </th>
                                            <th>Projected</th>
                                            <th>Actual+Projected</th>
                                            <th>Surplus/(Deficit)</th>
                                            <th>Budget Utilization in %</th>
                                            <th>Page no</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align: left">Total Income</td>
                                            <td><input type="number" name="total_income_audited" value=""></td>
                                            <td><input type="number" name="total_income_budget"
                                                    class="other_expenses_projected" row_index="ext010" value=""
                                                    id="other_expenses_budget_ext010"></td>
                                            <td><input type="number" name="total_income_actual"
                                                    class="other_expenses_actual" value="" row_index="ext010"
                                                    id="other_expenses_actual_ext010"></td>
                                            <td><input type="number" name="total_income_projected"
                                                    class="other_expenses_projected" value="" row_index="ext010"
                                                    id="other_expenses_projected_ext010"></td>
                                            <td><input type="number" name="total_income_actual_projected" value=""
                                                    row_index="ext010" id="other_expenses_actual_projected_ext010"></td>
                                            <td><input type="number" name="total_income_surplus" value=""
                                                    row_index="ext010" id="other_expenses_surplus_ext010"></td>
                                            <td><input type="text" name="total_income_utilized" value=""
                                                    row_index="ext010" id="other_expenses_utilized_ext010"></td>
                                            <td><input type="text" name="total_income_page_no" value=""></td>
                                        </tr>

                                        @php
                                            $get_salaries_budget_amount = DB::table(
                                                'proposed_annual_budget_salaries_items',
                                            )
                                                ->join(
                                                    'proposed_annual_budget_salaries',
                                                    'proposed_annual_budget_salaries_items.pabs_id',
                                                    '=',
                                                    'proposed_annual_budget_salaries.id',
                                                )
                                                ->where(
                                                    'proposed_annual_budget_salaries.budget_year',
                                                    $get_budget_year_name_1,
                                                )
                                                ->where(
                                                    'proposed_annual_budget_salaries.institute_code',
                                                    $r_institute_id,
                                                )
                                                ->sum('proposed_annual_budget_salaries_items.annual_gross_salary');

                                            $get_vacant_salaries_budget_amount = DB::table(
                                                'proposed_annual_budget_vacant_items',
                                            )
                                                ->join(
                                                    'proposed_annual_budget_vacant',
                                                    'proposed_annual_budget_vacant_items.pabvp_id',
                                                    '=',
                                                    'proposed_annual_budget_vacant.id',
                                                )
                                                ->where(
                                                    'proposed_annual_budget_vacant.budget_year',
                                                    $get_budget_year_name_1,
                                                )
                                                ->where('proposed_annual_budget_vacant.institute_code', $r_institute_id)
                                                ->sum('proposed_annual_budget_vacant_items.total_annua_budget');

                                            $get_other_salaries_budget_amount = DB::table(
                                                'annual_budget_other_emp_items',
                                            )
                                                ->join(
                                                    'annual_budget_other_emp',
                                                    'annual_budget_other_emp_items.paboe_id',
                                                    '=',
                                                    'annual_budget_other_emp.id',
                                                )
                                                ->where('annual_budget_other_emp.budget_year', $get_budget_year_name_1)
                                                ->where('annual_budget_other_emp.institute_code', $r_institute_id)
                                                ->sum('annual_budget_other_emp_items.total_budget_income');
                                        @endphp
                                        <tr>
                                            <td style="text-align: left">(a) Salary <br>
                                                Salaries and Allowances - Existing <br>
                                                Salaries and Allowances - New Hiring <br>
                                                Visiting Faculty/Trainee/HU P.F.

                                            </td>
                                            <td><br>
                                                <input type="number" name="salaries_allowances_existing_audited"
                                                    value=""> <br>
                                                <input type="number" name="salaries_allowances_vacant_audited"
                                                    value=""> <br>
                                                <input type="number" name="salaries_allowances_other_audited"
                                                    value="">
                                            </td>
                                            <td><br>
                                                <input type="number" name="salaries_allowances_existing_budget"
                                                    class="other_expenses_actual" row_index="ext01"
                                                    id="other_expenses_budget_ext01"
                                                    value="{{ $get_salaries_budget_amount }}"> <br>
                                                <input type="number" name="salaries_allowances_vacant_budget"
                                                    class="other_expenses_actual" row_index="ext02"
                                                    id="other_expenses_budget_ext02"
                                                    value="{{ $get_vacant_salaries_budget_amount }}"> <br>
                                                <input type="number" name="salaries_allowances_other_budget"
                                                    class="other_expenses_actual" row_index="ext03"
                                                    id="other_expenses_budget_ext03"
                                                    value="{{ $get_other_salaries_budget_amount }}">
                                            </td>
                                            <td><br>
                                                <input type="number" name="salaries_allowances_existing_actual"
                                                    class="other_expenses_actual" row_index="ext01"
                                                    id="other_expenses_actual_ext01" value=""> <br>
                                                <input type="number" name="salaries_allowances_vacant_actual"
                                                    class="other_expenses_actual" row_index="ext02"
                                                    id="other_expenses_actual_ext02" value=""> <br>
                                                <input type="number" name="salaries_allowances_other_actual"
                                                    class="other_expenses_actual" row_index="ext03"
                                                    id="other_expenses_actual_ext03" value="">
                                            </td>
                                            <td><br>
                                                <input type="number" name="salaries_allowances_existing_projected"
                                                    class="other_expenses_projected" class="" row_index="ext01"
                                                    id="other_expenses_projected_ext01"
                                                    value="{{ $get_salaries_budget_amount }}"> <br>
                                                <input type="number" name="salaries_allowances_vacant_projected"
                                                    class="other_expenses_projected" class="" row_index="ext02"
                                                    id="other_expenses_projected_ext02"
                                                    value="{{ $get_vacant_salaries_budget_amount }}"> <br>
                                                <input type="number" name="salaries_allowances_other_projected"
                                                    class="other_expenses_projected" class="" row_index="ext03"
                                                    id="other_expenses_projected_ext03"
                                                    value="{{ $get_other_salaries_budget_amount }}">
                                            </td>
                                            <td><br>
                                                <input type="number" name="salaries_allowances_existing_actual_projected"
                                                    value="{{ $get_salaries_budget_amount }}"
                                                    id="other_expenses_actual_projected_ext01" value="" readonly>
                                                <br>
                                                <input type="number" name="salaries_allowances_vacant_actual_projected"
                                                    value="{{ $get_vacant_salaries_budget_amount }}"
                                                    id="other_expenses_actual_projected_ext02" value="" readonly>
                                                <br>
                                                <input type="number" name="salaries_allowances_other_actual_projected"
                                                    value="{{ $get_other_salaries_budget_amount }}"
                                                    id="other_expenses_actual_projected_ext03" value="" readonly>
                                            </td>
                                            <td><br>
                                                <input type="number" name="salaries_allowances_existing_surplus"
                                                    id="other_expenses_surplus_ext01"
                                                    value="{{ $get_salaries_budget_amount }}" readonly> <br>
                                                <input type="number" name="salaries_allowances_vacant_surplus"
                                                    id="other_expenses_surplus_ext02"
                                                    value="{{ $get_vacant_salaries_budget_amount }}" readonly> <br>
                                                <input type="number" name="salaries_allowances_other_surplus"
                                                    id="other_expenses_surplus_ext03"
                                                    value="{{ $get_other_salaries_budget_amount }}" readonly>
                                            </td>
                                            <td><br>
                                                <input type="text" name="salaries_allowances_existing_utilized"
                                                    id="other_expenses_utilized_ext01" value="100%" readonly> <br>
                                                <input type="text" name="salaries_allowances_vacant_utilized"
                                                    id="other_expenses_utilized_ext02" value="100%" readonly> <br>
                                                <input type="text" name="salaries_allowances_other_utilized"
                                                    id="other_expenses_utilized_ext03" value="100%" readonly>
                                            </td>
                                            <td><br>
                                                <input type="text" name="salaries_allowances_existing_page_no"
                                                    value=""> <br>
                                                <input type="text" name="salaries_allowances_vacant_page_no"
                                                    value=""> <br>
                                                <input type="text" name="salaries_allowances_other_page_no"
                                                    value="">
                                            </td>
                                        </tr>
                                        <tr style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: right;">Total Salaries
                                                (a)</td>
                                            <td id="total9" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total10" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total11" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total12" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total13" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total14" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total15" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total16" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left" colspan="9">(b) Other Expenses</td>
                                        </tr>
                                        @foreach ($budget_group_account_listing as $key => $item)
                                            @php
                                                // $get_budget_amount = DB::table('proposed_annual_budget_items')
                                                //     ->where('budget_group_acc_code', $item->budget_group_acc_code)
                                                //     ->sum('total_budget_amount');

                                                $get_budget_amount = DB::table('proposed_annual_budget_items')
                                                    ->join(
                                                        'proposed_annual_budget',
                                                        'proposed_annual_budget_items.pab_id',
                                                        '=',
                                                        'proposed_annual_budget.id',
                                                    )
                                                    ->where(
                                                        'proposed_annual_budget.budget_year',
                                                        $get_budget_year_name_1,
                                                    )
                                                    ->where(
                                                        'proposed_annual_budget.budget_group_acc_code',
                                                        $item->budget_group_acc_code,
                                                    )
                                                    ->where('proposed_annual_budget.institute_code', $r_institute_id)
                                                    ->sum('proposed_annual_budget_items.total_budget_amount');

                                                $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_budget_group_acc(
                                                    $item->budget_group_acc_code,
                                                );
                                                if (!empty($get_cms_old_ids)) {
                                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                                } else {
                                                    $cms_old_ids = '';
                                                }

                                                if ($cms_old_ids != '') {
                                                    $total_show = DB::select(
                                                        "SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        AND (project_id='" .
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
                                                            $from_date .
                                                            "' and '" .
                                                            $to_date .
                                                            "'",
                                                    );
                                                    $total_amount = $total_show[0]->balance;
                                                } else {
                                                    $total_amount = 0;
                                                }
                                                // dd($cms_old_ids,$item->budget_group_acc_code,$budgetYear);
                                                $projected_a = $get_budget_amount - $total_amount;
                                                $actualpprojected_a = $total_amount + $projected_a;
                                                $surplus_a = $get_budget_amount - $actualpprojected_a;
                                                if ($get_budget_amount != 0 && $actualpprojected_a != 0) {
                                                    $utilization_a = ($actualpprojected_a / $get_budget_amount) * 100;
                                                } else {
                                                    $utilization_a = 0;
                                                }

                                            @endphp

                                            <tr>

                                                <td style="text-align: left">{{ ++$key }}.

                                                    <input type="hidden" name="other_expenses_detail_group_acc[]"
                                                        value="{{ $item->budget_group_acc }}">
                                                    <input type="hidden" name="other_expenses_detail_group_acc_code[]"
                                                        value="{{ $item->budget_group_acc_code }}">

                                                </td>
                                                <td><input type="number" name="other_expenses_audited[]" value="">

                                                </td>
                                                <td><input type="number" name="other_expenses_budget[]"
                                                        class="other_expenses_actual"
                                                        id="other_expenses_budget_{{ $key }}"
                                                        row_index="{{ $key }}"
                                                        value="{{ $get_budget_amount }}">
                                                </td>
                                                <td>
                                                    {{-- @php
                                                     var_dump($cms_old_ids);
                                                    @endphp --}}
                                                    {{-- <br> --}}
                                                    <input type="number" name="other_expenses_actual[]"
                                                        class="other_expenses_actual"
                                                        id="other_expenses_actual_{{ $key }}"
                                                        row_index="{{ $key }}" value="{{ $total_amount }}">
                                                </td>
                                                <td><input type="number" name="other_expenses_projected[]"
                                                        class="other_expenses_projected"
                                                        id="other_expenses_projected_{{ $key }}"
                                                        row_index="{{ $key }}" value="{{ $projected_a }}">
                                                </td>
                                                <td><input type="number" name="other_expenses_actual_projected[]"
                                                        class="other_expenses_actual_projected"
                                                        id="other_expenses_actual_projected_{{ $key }}"
                                                        row_index="{{ $key }}"
                                                        value="{{ $actualpprojected_a }}" readonly></td>
                                                <td><input type="number" name="other_expenses_surplus[]"
                                                        value="{{ $surplus_a }}"
                                                        id="other_expenses_surplus_{{ $key }}"
                                                        row_index="{{ $key }}" readonly>
                                                </td>
                                                <td><input type="text" name="other_expenses_utilized[]"
                                                        id="other_expenses_utilized_{{ $key }}"
                                                        value="{{ $utilization_a }}%" row_index="{{ $key }}"
                                                        readonly></td>
                                                <td><input type="text" name="other_expenses_page_no[]" value="">
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr style="background-color: #333f4f;">
                                            <td style="font-weight:bold;text-align: right;color: white;">Total Other
                                                Expenses (b)</td>
                                            <td>
                                            </td>
                                            <td>
                                            </td>
                                            <td id="total1" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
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
                                            <td id="total7" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                            <td id="total8" style="font-weight:bold;text-align: left;color: white;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="font-weight:bold;text-align: right">Total Expenses (a + b)</td>
                                            <td>
                                            </td>
                                            <td>
                                            </td>
                                            <td id="total17" style="font-weight:bold;text-align: left"></td>
                                            <td id="total18" style="font-weight:bold;text-align: left"></td>
                                            <td id="total19" style="font-weight:bold;text-align: left"></td>
                                            <td id="total20" style="font-weight:bold;text-align: left"></td>
                                            <td id="total21" style="font-weight:bold;text-align: left"></td>
                                            <td id="total22" style="font-weight:bold;text-align: left"></td>
                                            <td id="total23" style="font-weight:bold;text-align: left"></td>
                                            <td id="total24" style="font-weight:bold;text-align: left"></td>
                                        </tr>

                                        <tr>
                                            <td style="font-weight:bold;text-align: right">Surplus / Deficit</td>
                                            <td>
                                            </td>
                                            <td>
                                            </td>
                                            <td id="total180" style="font-weight:bold;text-align: left"></td>
                                            <td id="total190" style="font-weight:bold;text-align: left"></td>
                                            <td id="total200" style="font-weight:bold;text-align: left"></td>
                                            <td id="total210" style="font-weight:bold;text-align: left"></td>
                                            <td id="total220" style="font-weight:bold;text-align: left"></td>
                                            <td id="total230" style="font-weight:bold;text-align: left"></td>
                                            <td style="font-weight:bold;text-align: left"></td>
                                            <td style="font-weight:bold;text-align: left"></td>
                                        </tr>

                                    </tbody>
                                </table>
                            @else
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right"><button type="submit" name="submitbtn"
                                            value="1" class="btn btn-dark ms-3 me-3">Update</button></div>
                                </div>
                                @php
                                    $get_budget_year_name = DB::table('acc_financial_year')
                                        ->where('FINANCIAL_YEAR_CODE', $budget_year)
                                        ->first();
                                    $get_budget_year_name_1 = isset($get_budget_year_name->financial_year)
                                        ? $get_budget_year_name->financial_year
                                        : '';
                                @endphp
                                <div style="margin: 1px;overflow:auto">
                                    <button class="btn btn-info" type="button" id="show">Show Proposed / Draft Budget</button>
                                    <table class="table-container responsive" id="expensesTable">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark text-white" colspan="9" rowspan="2">Details</th>
                                                <th class="bg-dark text-white hidden" colspan="2" rowspan="2"></th>

                                            </tr>
                                        </thead>
                                        <thead>
                                            <tr>
                                                <th rowspan="4">Detail Account</th>

                                                <th>Institute</th>
                                                <th>Audited</th>

                                                <th class="hidden">Proposed Budget</th>
                                                <th class="hidden">Draft Budget</th>

                                                <th>Approved Budget</th>
                                                <th>Actual <br>
                                                    {{ date('d-M-Y', strtotime($from_date)) }} to
                                                    {{ date('d-M-Y', strtotime($to_date)) }}
                                                </th>
                                                <th>Projected</th>
                                                <th>Actual+Projected</th>
                                                <th>Surplus/(Deficit)</th>
                                                <th>Budget Utilization in %</th>
                                                {{-- <th>Page no</th> --}}
                                                {{-- <th>Budget <br>
                                                    2023-24
                                                </th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            
                                            {{-- Trial  --}}
                                            @if (isset($r_institute_id1))
<tr>
    <td style="text-align: left">Total Income</td>
    <td>{{ $r_institute_id1 }}</td>


    <td><input type="number" name="total_income_audited"
        value="{{ $report->total_income_audited }}"
        class="other_expenses_audited" row_index="ext010"
        id="other_expenses_audited_ext010"></td>

    <td class="hidden"><input type="number"
        name="total_income_proposed"
        value="{{ $report->total_income_proposed }}"
        class="other_expenses_actual" readonly
        id="total_income_proposed_{{ $key }}"
        row_index="{{ $key }}"></td>
<td class="hidden"><input type="number"
        name="total_income_draft"
        value="{{ $report->total_income_draft }}"
        class="other_expenses_actual"
        id="total_income_draft_{{ $key }}"
        row_index="{{ $key }}"></td>


    <td><input type="number" name="total_income_budget"
            value="{{ $report->total_income_budget }}"
            class="other_expenses_actual" row_index="ext010"
            id="other_expenses_budget_ext010"></td>
           
    <td><input type="number" name="total_income_actual"
            value="{{ $report->total_income_actual }}"
            class="other_expenses_actual" row_index="ext010"
            id="other_expenses_actual_ext010"></td>
    <td><input type="number" name="total_income_projected"
            value="{{ $report->total_income_projected }}"
            class="other_expenses_projected" row_index="ext010"
            id="other_expenses_projected_ext010"></td>
    <td><input type="number" name="total_income_actual_projected"
            value="{{ $report->total_income_actual_projected }}"
            row_index="ext010" id="other_expenses_actual_projected_ext010"></td>
    <td><input type="number" name="total_income_surplus"
            value="{{ $report->total_income_surplus }}" row_index="ext010"
            id="other_expenses_surplus_ext010"></td>
    <td><input type="text" name="total_income_utilized"
            value="{{ $report->total_income_utilized }}" row_index="ext010"
            id="other_expenses_utilized_ext010"></td>
    {{-- <td><input type="text" name="total_income_page_no"
            value="{{ $report->total_income_page_no }}"></td> --}}
</tr>

<tr>
    <td style="text-align: left">(a) Salary <br>
        Salaries and Allowances - Existing <br>
        Salaries and Allowances - New Hiring <br>
        Visiting Faculty/Trainee/HU P.F.
    </td>
    <td>{{ $r_institute_id1 }}</td>



    <td><br>
        <input type="number" name="salaries_allowances_existing_audited"
            value="{{ $report->salaries_allowances_existing_audited }}"
            class="other_expenses_audited" row_index="ext01"
            id="other_expenses_audited_ext01"> <br>
        <input type="number" name="salaries_allowances_vacant_audited"
            value="{{ $report->salaries_allowances_vacant_audited }}"
            class="other_expenses_audited" row_index="ext02"
            id="other_expenses_audited_ext02"> <br>
        <input type="number" name="salaries_allowances_other_audited"
            value="{{ $report->salaries_allowances_other_audited }}"
            class="other_expenses_actual" row_index="ext03"
            id="other_expenses_audited_ext03">
    </td>



    <td class="hidden"><br>

        <input type="number"
        name="salaries_allowances_existing_proposed"
        value="{{ $report->salaries_allowances_existing_proposed }}"
        class="salaries_allowances_existing_proposed" readonly
        id="salaries_allowances_existing_proposed_{{ $key }}"
        row_index="{{ $key }}"><br>
        <input type="number"
        name="salaries_allowances_vacant_proposed"
        value="{{ $report->salaries_allowances_vacant_proposed }}"
        class="salaries_allowances_vacant_proposed" readonly
        id="salaries_allowances_vacant_proposed_{{ $key }}"
        row_index="{{ $key }}"><br>
        <input type="number"
        name="salaries_allowances_other_proposed"
        value="{{ $report->salaries_allowances_other_proposed }}"
        class="salaries_allowances_other_proposed" readonly
        id="salaries_allowances_other_proposed_{{ $key }}"
        row_index="{{ $key }}">

       
    
    </td>

    <td class="hidden"><br>

        
        <input type="number"
        name="salaries_allowances_existing_draft"
        value="{{ $report->salaries_allowances_existing_draft }}"
        class="salaries_allowances_existing_"
        id="total_income_draft_{{ $key }}"
        row_index="{{ $key }}"><br>
        <input type="number"
        name="salaries_allowances_vacant_proposed"
        value="{{ $report->salaries_allowances_vacant_proposed }}"
        class="salaries_allowances_vacant_proposed" readonly
        id="salaries_allowances_vacant_proposed_{{ $key }}"
        row_index="{{ $key }}"><br>
        <input type="number"
        name="salaries_allowances_other_proposed"
        value="{{ $report->salaries_allowances_other_proposed }}"
        class="salaries_allowances_other_proposed" readonly
        id="salaries_allowances_other_proposed_{{ $key }}"
        row_index="{{ $key }}">
    
    </td>
  
  
    <td><br>
        <input type="number" name="salaries_allowances_existing_budget"
            value="{{ $report->salaries_allowances_existing_budget }}"
            class="other_expenses_actual" row_index="ext01"
            id="other_expenses_budget_ext01"> <br>
        <input type="number" name="salaries_allowances_vacant_budget"
            value="{{ $report->salaries_allowances_vacant_budget }}"
            class="other_expenses_actual" row_index="ext02"
            id="other_expenses_budget_ext02"> <br>
        <input type="number" name="salaries_allowances_other_budget"
            value="{{ $report->salaries_allowances_other_budget }}"
            class="other_expenses_actual" row_index="ext03"
            id="other_expenses_budget_ext03">
    </td>
    <td><br>
        <input type="number" name="salaries_allowances_existing_actual"
            value="{{ $report->salaries_allowances_existing_actual }}"
            class="other_expenses_actual" row_index="ext01"
            id="other_expenses_actual_ext01"> <br>
        <input type="number" name="salaries_allowances_vacant_actual"
            value="{{ $report->salaries_allowances_vacant_actual }}"
            class="other_expenses_actual" row_index="ext02"
            id="other_expenses_actual_ext02"> <br>
        <input type="number" name="salaries_allowances_other_actual"
            value="{{ $report->salaries_allowances_other_actual }}"
            class="other_expenses_actual" row_index="ext03"
            id="other_expenses_actual_ext03">
    </td>
    <td><br>
        <input type="number" name="salaries_allowances_existing_projected" class="other_expenses_projected"
            value="{{ $report->salaries_allowances_existing_projected }}"
            row_index="ext01" id="other_expenses_projected_ext01"> <br>
        <input type="number" name="salaries_allowances_vacant_projected" class="other_expenses_projected"
            value="{{ $report->salaries_allowances_vacant_projected }}"
            row_index="ext02" id="other_expenses_projected_ext02"> <br>
        <input type="number" name="salaries_allowances_other_projected" class="other_expenses_projected"
            value="{{ $report->salaries_allowances_other_projected }}"
            row_index="ext03" id="other_expenses_projected_ext03">
    </td>
    <td><br>
        <input type="number" name="salaries_allowances_existing_actual_projected"
            value="{{ $report->salaries_allowances_existing_actual_projected }}"
            id="other_expenses_actual_projected_ext01" readonly> <br>
        <input type="number" name="salaries_allowances_vacant_actual_projected"
            value="{{ $report->salaries_allowances_vacant_actual_projected }}"
            id="other_expenses_actual_projected_ext02" readonly> <br>
        <input type="number" name="salaries_allowances_other_actual_projected"
            value="{{ $report->salaries_allowances_other_actual_projected }}"
            id="other_expenses_actual_projected_ext03" readonly>
    </td>
    <td><br>
        <input type="number" name="salaries_allowances_existing_surplus"
            value="{{ $report->salaries_allowances_existing_surplus }}"
            id="other_expenses_surplus_ext01" readonly> <br>
        <input type="number" name="salaries_allowances_vacant_surplus"
            value="{{ $report->salaries_allowances_vacant_surplus }}"
            id="other_expenses_surplus_ext02" readonly> <br>
        <input type="number" name="salaries_allowances_other_surplus"
            value="{{ $report->salaries_allowances_other_surplus }}"
            id="other_expenses_surplus_ext03" readonly>
    </td>
    <td><br>
        <input type="text" name="salaries_allowances_existing_utilized"
            value="{{ $report->salaries_allowances_existing_utilized }}"
            id="other_expenses_utilized_ext01" readonly> <br>
        <input type="text" name="salaries_allowances_vacant_utilized"
            value="{{ $report->salaries_allowances_vacant_utilized }}"
            id="other_expenses_utilized_ext02" readonly> <br>
        <input type="text" name="salaries_allowances_other_utilized"
            value="{{ $report->salaries_allowances_other_utilized }}"
            id="other_expenses_utilized_ext03" readonly>
    </td>
    {{-- <td><br>
        <input type="text" name="salaries_allowances_existing_page_no"
            value="{{ $report->salaries_allowances_existing_page_no }}"> <br>
        <input type="text" name="salaries_allowances_vacant_page_no"
            value="{{ $report->salaries_allowances_vacant_page_no }}"> <br>
        <input type="text" name="salaries_allowances_other_page_no"
            value="{{ $report->salaries_allowances_other_page_no }}">
    </td> --}}
</tr>

<tr style="background-color: #333f4f;">
    <td style="color: white; font-weight: 700; text-align: right;">Total Salaries
        (a)</td>
        <td></td>
        <td class="hidden"></td>
        <td class="hidden"></td>
    <td id="total9" style="color: white; font-weight: 700; text-align: left;">
    </td>
    <td id="total10" style="color: white; font-weight: 700; text-align: left;">
    </td>
    <td id="total11" style="color: white; font-weight: 700; text-align: left;">
    </td>
    <td id="total12" style="color: white; font-weight: 700; text-align: left;">
    </td>
    <td id="total13" style="color: white; font-weight: 700; text-align: left;">
    </td>
    <td id="total14" style="color: white; font-weight: 700; text-align: left;">
    </td>
    <td id="total15" style="color: white; font-weight: 700; text-align: left;">
    </td>
    {{-- <td id="total16" style="color: white; font-weight: 700; text-align: left;">
    </td> --}}
</tr>

@endif
{{-- Trial  --}}
                                            <tr>
                                                <td style="text-align: left" colspan="9">(b) Other Expenses</td>
                                            </tr>

                                            @foreach ($reportItems as $key => $item)
                                                <tr>
                                                    <td
                                                        style="text-align: left; word-wrap: break-word; min-width: 270px; white-space: pre-line;">
                                                        {{ ++$key }}. {{ $item->other_expenses_detail_group_acc }}
                                                    </td>
                                                    <input type="hidden" name="child_id[]"
                                                        value="{{ $item->child_id }}">
                                                    <input type="hidden" name="other_expenses_detail_group_acc_code[]"
                                                        value="{{ $item->other_expenses_detail_group_acc_code }}">
                                                    </td>
                                                    <td>
                                                        @php
                                                            $get_institute_name = DB::table(
                                                                'acc_collection_disbursements_report',
                                                            )
                                                                ->where('id', $item->pabr_id)
                                                                ->first();
                                                        @endphp

                                                        {{ $get_institute_name->institute_code }}
                                                    </td>



                                                    <td><input type="number" name="other_expenses_audited[]"
                                                        value="{{ $item->other_expenses_audited }}"
                                                        class="other_expenses_audited"
                                                        id="other_expenses_audited_{{ $key }}"
                                                        row_index="{{ $key }}"></td>









                                                    <td class="hidden"><input type="number"
                                                            name="other_expenses_budget_proposed[]"
                                                            value="{{ $item->other_expenses_budget_proposed }}"
                                                            class="other_expenses_proposed" readonly
                                                            id="other_expenses_budget_proposed_{{ $key }}"
                                                            row_index="{{ $key }}"></td>
                                                    <td class="hidden"><input type="number"
                                                            name="other_expenses_budget_draft[]"
                                                            value="{{ $item->other_expenses_budget_draft }}"
                                                            class="other_expenses_draft"
                                                            id="other_expenses_budget_draft_{{ $key }}"
                                                            row_index="{{ $key }}"></td>
                                                    <td><input type="number" name="other_expenses_budget[]"
                                                            value="{{ $item->other_expenses_budget }}"
                                                            class="other_expenses_budget"
                                                            id="other_expenses_budget_{{ $key }}"
                                                            row_index="{{ $key }}"></td>
                                                    <td>
                                                        @php
                                                             $get_cms_old_ids = \App\Models\User::get_cms_old_ids_by_budget_group_acc(
                                                    $item->other_expenses_detail_group_acc_code
                                                );

                                                
                                                if (!empty($get_cms_old_ids)) {
                                                    $cms_old_ids = implode(',', $get_cms_old_ids);
                                                } else {
                                                    $cms_old_ids = '';
                                                }

        //                                         AND (project_id='" .
        //                                                     $projectOld .
        //                                                     "' or nvl('" .
        //                                                     $projectOld .
        //                                                     "',0)=0)
        // AND (faculty_id='" .
        //                                                     $facultyOld .
        //                                                     "' or nvl('" .
        //                                                     $facultyOld .
        //                                                     "',0)=0)

                                                if ($cms_old_ids != '') {

                                                    
                                                    $total_show = DB::select(
                                                        "SELECT nvl(sum(dr),0)-nvl(sum(cr),0) as balance
        FROM transactions_drcr_ums
        WHERE detail_account_id IN ($cms_old_ids)
        
        AND TRUNC(transaction_date) between '" .
                                                            $from_date .
                                                            "' and '" .
                                                            $to_date .
                                                            "'",
                                                    );
                                                    $total_amount = $total_show[0]->balance;
                                                    // dd($total_amount,$cms_old_ids,$facultyOld,$projectOld);
                                                } else {
                                                    $total_amount = 0;
                                                }
                                                // dd($cms_old_ids,$item->budget_group_acc_code,$budgetYear);
                                                
                                                // if ($item->other_expenses_actual!=null || $item->other_expenses_actual!=0) {
                                                    if (!empty($item->other_expenses_actual)) {
                                                        // dd($total_amount,$cms_old_ids,$facultyOld,$projectOld,$item->other_expenses_actual);
                                                    // dd($get_cms_old_ids,$from_date,$to_date);

                                                    $get_budget_amount=$item->other_expenses_budget;
                                                    $projected_a = $get_budget_amount - $item->other_expenses_actual;
                                                    $actualpprojected_a = $item->other_expenses_actual + $projected_a;
                                                    $surplus_a = $get_budget_amount - $actualpprojected_a;
                                                    if ($get_budget_amount != 0 && $actualpprojected_a != 0) {
                                                        $utilization_a = ($actualpprojected_a / $get_budget_amount) * 100;
                                                    } else {
                                                        $utilization_a = 0;
                                                    }

                                                    $total_amount=$item->other_expenses_actual;

                                                } else {
                                                    $get_budget_amount=$item->other_expenses_budget;
                                                    $projected_a = $get_budget_amount - $total_amount;
                                                    $actualpprojected_a = $total_amount + $projected_a;
                                                    $surplus_a = $get_budget_amount - $actualpprojected_a;
                                                    if ($get_budget_amount != 0 && $actualpprojected_a != 0) {
                                                        $utilization_a = ($actualpprojected_a / $get_budget_amount) * 100;
                                                    } else {
                                                        $utilization_a = 0;
                                                    }
                                                    // dd('aa');
                                                    
                                                }
                                                
                                                        @endphp
                                                        <input type="number" name="other_expenses_actual[]"
                                                            value="{{ $total_amount }}"
                                                            class="other_expenses_actual"
                                                            id="other_expenses_actual_{{ $key }}"
                                                            row_index="{{ $key }}"></td>
                                                    <td><input type="number" name="other_expenses_projected[]"
                                                            class="other_expenses_projected"
                                                            value="{{ $projected_a }}"
                                                            id="other_expenses_projected_{{ $key }}"
                                                            row_index="{{ $key }}"></td>
                                                    <td><input type="number" name="other_expenses_actual_projected[]"
                                                            value="{{ $actualpprojected_a }}"
                                                            class="other_expenses_actual_projected"
                                                            id="other_expenses_actual_projected_{{ $key }}"
                                                            row_index="{{ $key }}" readonly></td>
                                                    <td><input type="number" name="other_expenses_surplus[]"
                                                            value="{{ $surplus_a }}"
                                                            id="other_expenses_surplus_{{ $key }}"
                                                            row_index="{{ $key }}" readonly></td>
                                                    <td><input type="text" name="other_expenses_utilized[]"
                                                            value="{{ $utilization_a }}"
                                                            id="other_expenses_utilized_{{ $key }}"
                                                            row_index="{{ $key }}" readonly></td>
                                                    {{-- <td>

                                                        <input type="text" name="other_expenses_page_no[]"
                                                        value="{{ $item->other_expenses_page_no }}"> 
                                                        @php
                                                            $get_budget_amount = DB::table(
                                                                'proposed_annual_budget_items',
                                                            )
                                                                ->join(
                                                                    'proposed_annual_budget',
                                                                    'proposed_annual_budget_items.pab_id',
                                                                    '=',
                                                                    'proposed_annual_budget.id',
                                                                )
                                                                ->where('proposed_annual_budget.budget_year', '2023-24')
                                                                ->where(
                                                                    'proposed_annual_budget.budget_group_acc_code',
                                                                    $item->other_expenses_detail_group_acc_code,
                                                                )
                                                                ->where(
                                                                    'proposed_annual_budget.institute_code',
                                                                    $get_institute_name->institute_code,
                                                                )
                                                                ->sum(
                                                                    'proposed_annual_budget_items.total_budget_amount',
                                                                );
                                                        @endphp
                                                        <input type="text" name="other_expenses_page_no[]"
                                                                value="{{ $item->other_expenses_page_no }}">
                                                        <input type="text" name="other_expenses_page_no[]"
                                                            value="{{ $get_budget_amount }}">

                                                    </td> --}}
                                                </tr>
                                            @endforeach

                                            <tr style="background-color: #333f4f;">
                                                <td style="font-weight:bold;text-align: right;color: white;">Total Other
                                                    Expenses (b)</td>
                                                    <td></td>
                                                <td class="hidden">
                                                </td>

                                                <td class="hidden">
                                                </td>
                                                <td id="total1"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total2"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total3"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total4"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total5"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total6"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total7"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                {{-- <td id="total8"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td> --}}
                                            </tr>

                                            <tr>
                                                <td style="font-weight:bold;text-align: right">Total Expenses (a + b)</td>
                                                <td></td>
                                                <td class="hidden">
                                                </td>

                                                <td class="hidden">
                                                </td>
                                                <td id="total17" style="font-weight:bold;text-align: left"></td>
                                                <td id="total18" style="font-weight:bold;text-align: left"></td>
                                                <td id="total19" style="font-weight:bold;text-align: left"></td>
                                                <td id="total20" style="font-weight:bold;text-align: left"></td>
                                                <td id="total21" style="font-weight:bold;text-align: left"></td>
                                                <td id="total22" style="font-weight:bold;text-align: left"></td>
                                                <td id="total23" style="font-weight:bold;text-align: left"></td>
                                                {{-- <td id="total24" style="font-weight:bold;text-align: left"></td> --}}
                                            </tr>

                                            <tr>
                                                <td style="font-weight:bold;text-align: right">Surplus / Deficit</td>
                                                <td></td>
                                                <td class="hidden">
                                                </td>
                                                <td class="hidden">
                                                </td>
                                                <td id="total180" style="font-weight:bold;text-align: left"></td>
                                                <td id="total190" style="font-weight:bold;text-align: left"></td>
                                                <td id="total200" style="font-weight:bold;text-align: left"></td>
                                                <td id="total210" style="font-weight:bold;text-align: left"></td>
                                                <td id="total220" style="font-weight:bold;text-align: left"></td>
                                                <td id="total230" style="font-weight:bold;text-align: left"></td>
                                                <td style="font-weight:bold;text-align: left"></td>
                                                {{-- <td style="font-weight:bold;text-align: left"></td> --}}
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </form>

                        {{-- <table class="table table-striped" id="example23">
                            <thead class="bg-blue text-white fw-normal">
                                <th class="fw-normal" style="width: 78px;">TITLE OF ACCOUNTS</th>
                                <th class="fw-normal">FACULTY</th>
                                <th class="fw-normal">AMOUNT</th>
                            </thead>
                            <tbody>

                                @php
                                    $report_data_list=DB::select("");
                                @endphp
                                @forelse ($report_data_list as $item)
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3">No data found</td>
                                    </tr>
                                @endforelse

                            </tbody>

                            <tfoot>
                                <tr>
                                    <th>Total</th>
                                    <th></th> <!-- Placeholder for Voucher Type -->
                                    <th></th> <!-- Placeholder for Transaction ID -->
                                    <th></th> <!-- Placeholder for Description Opening Balance -->
                                    <th></th> <!-- Placeholder for Instrument No -->
                                    <th class="totalDebit">0</th> <!-- Placeholder for Debit Total -->
                                    <th class="totalCredit">0</th> <!-- Placeholder for Credit Total -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                </tr>
                            </tfoot>

                        </table> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(document).on('keyup',
            '.other_expenses_actual ,.other_expenses_budget,.other_expenses_actual, .other_expenses_actual',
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
                var utitotal = actualtotal ? (actualtotal / budget * 100).toFixed(2) : 0;
                $(`#other_expenses_utilized_${index}`).val(`${utitotal}%`);

                calculateTotals();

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
                var utitotal = actualtotal ? (actualtotal / budget * 100).toFixed(2) : 0;
                $(`#other_expenses_utilized_${index}`).val(`${utitotal}%`);

                calculateTotals();

            });

        $(document).ready(function() {
            $('#comp_code').change(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $('#show').on('click', function () {
                    alert('hi')
            if ($('.hidden').is(':visible')) { // Checks if the element is visible
                $('.hidden').hide();          // Hides the element
                $(this).text('Show Proposed / Draft Budget'); // Changes button text to "Show"
            } else {
                $('.hidden').show();          // Shows the element
                $(this).text('Hide Proposed / Draft Budget'); // Changes button text to "Hide"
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
            $('#show').on('click', function () {
            if ($('.hidden').is(':visible')) { // Checks if the element is visible
                $('.hidden').hide();          // Hides the element
                $(this).text('Show Proposed / Draft Budget'); // Changes button text to "Show"
            } else {
                $('.hidden').show();          // Shows the element
                $(this).text('Hide Proposed / Draft Budget'); // Changes button text to "Hide"
            }
        });
            // Function to calculate totals
            function calculateTotals() {
                // Initialize totals variables
                let total9 = 0,
                    total10 = 0,
                    total11 = 0,
                    total12 = 0,
                    total13 = 0,
                    total14 = 0,
                    total15 = 0,
                    total16 = 0;
                let total1 = 0,
                    total2 = 0,
                    total3 = 0,
                    total4 = 0,
                    total5 = 0,
                    total6 = 0,
                    total7 = 0,
                    total8 = 0;
                let total_s1 = 0,
                    total_s2 = 0,
                    total_s3 = 0,
                    total_s4 = 0,
                    total_s5 = 0,
                    total_s6 = 0,
                    total_s7 = 0,
                    total_s8 = 0;

                // Calculate totals for each row
                $('tbody tr').each(function() {
                    let row = $(this);
                    let audited = parseFloat(row.find('input[name^="other_expenses_audited"]').val()) || 0;
                    let budget = parseFloat(row.find('input[name^="other_expenses_budget"]').val()) || 0;
                    let actual = parseFloat(row.find('input[name^="other_expenses_actual"]').val()) || 0;
                    let projected = parseFloat(row.find('input[name^="other_expenses_projected"]').val()) ||
                        0;
                    let actualProjected = parseFloat(row.find(
                        'input[name^="other_expenses_actual_projected"]').val()) || 0;
                    let surplus = parseFloat(row.find('input[name^="other_expenses_surplus"]').val()) || 0;
                    let utilized = parseFloat(row.find('input[name^="other_expenses_utilized"]').val()) ||
                        0;

                    // Accumulate totals
                    total1 += audited;
                    total2 += budget;
                    total3 += actual;
                    total4 += projected;
                    total5 += actualProjected;
                    total6 += surplus;
                    total7 += utilized;

                    let existingAudited = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_audited"]').val()) || 0;
                    let vacantAudited = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_audited"]').val()) || 0;
                    let otherAudited = parseFloat(row.find(
                        'input[name="salaries_allowances_other_audited"]').val()) || 0;

                    let existingBudget = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_budget"]').val()) || 0;
                    let vacantBudget = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_budget"]').val()) || 0;
                    let otherBudget = parseFloat(row.find('input[name="salaries_allowances_other_budget"]')
                        .val()) || 0;

                    let existingActual = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_actual"]').val()) || 0;
                    let vacantActual = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_actual"]').val()) || 0;
                    let otherActual = parseFloat(row.find('input[name="salaries_allowances_other_actual"]')
                        .val()) || 0;

                    let existingProjected = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_projected"]').val()) || 0;
                    let vacantProjected = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_projected"]').val()) || 0;
                    let otherProjected = parseFloat(row.find(
                        'input[name="salaries_allowances_other_projected"]').val()) || 0;

                    let existingActualProjected = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_actual_projected"]').val()) || 0;
                    let vacantActualProjected = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_actual_projected"]').val()) || 0;
                    let otherActualProjected = parseFloat(row.find(
                        'input[name="salaries_allowances_other_actual_projected"]').val()) || 0;

                    let existingSurplus = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_surplus"]').val()) || 0;
                    let vacantSurplus = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_surplus"]').val()) || 0;
                    let otherSurplus = parseFloat(row.find(
                        'input[name="salaries_allowances_other_surplus"]').val()) || 0;

                    let existingUtilized = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_utilized"]').val()) || 0;
                    let vacantUtilized = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_utilized"]').val()) || 0;
                    let otherUtilized = parseFloat(row.find(
                        'input[name="salaries_allowances_other_utilized"]').val()) || 0;

                    let existingPageNo = parseFloat(row.find(
                        'input[name="salaries_allowances_existing_page_no"]').val()) || 0;
                    let vacantPageNo = parseFloat(row.find(
                        'input[name="salaries_allowances_vacant_page_no"]').val()) || 0;
                    let otherPageNo = parseFloat(row.find('input[name="salaries_allowances_other_page_no"]')
                        .val()) || 0;

                    // Accumulate totals
                    total9 += existingAudited + vacantAudited + otherAudited;
                    total10 += existingBudget + vacantBudget + otherBudget;
                    total11 += existingActual + vacantActual + otherActual;
                    total12 += existingProjected + vacantProjected + otherProjected;
                    total13 += existingActualProjected + vacantActualProjected + otherActualProjected;
                    total14 += existingSurplus + vacantSurplus + otherSurplus;
                    total15 += existingUtilized + vacantUtilized + otherUtilized;
                    total16 += existingPageNo + vacantPageNo + otherPageNo;
                    total_s1 = total1 + total9;
                    total_s2 = total2 + total10;
                    total_s3 = total3 + total11;
                    total_s4 = total4 + total12;
                    total_s5 = total5 + total13;
                    total_s6 = total6 + total14;
                    total_s7 = total7 + total15;
                    total_s8 = total8 + total16;
                });

                // Update totals in the table
                $('#total1').text(total1.toFixed(2));
                $('#total2').text(total2.toFixed(2));
                $('#total3').text(total3.toFixed(2));
                $('#total4').text(total4.toFixed(2));
                $('#total5').text(total5.toFixed(2));
                $('#total6').text(total6.toFixed(2));
                $('#total9').text(total9.toFixed(2));
                $('#total10').text(total10.toFixed(2));
                $('#total11').text(total11.toFixed(2));
                $('#total12').text(total12.toFixed(2));
                $('#total13').text(total13.toFixed(2));
                $('#total14').text(total14.toFixed(2));
                $('#total17').text(total_s1.toFixed(2));
                $('#total18').text(total_s2.toFixed(2));
                $('#total19').text(total_s3.toFixed(2));
                $('#total20').text(total_s4.toFixed(2));
                $('#total21').text(total_s5.toFixed(2));
                $('#total22').text(total_s6.toFixed(2));

                var total_income_audited = parseFloat($('input[name="total_income_audited"]').val()) || 0;
                var total_income_budget = parseFloat($('input[name="total_income_budget"]').val()) || 0;
                var total_income_actual = parseFloat($('input[name="total_income_actual"]').val()) || 0;
                var total_income_projected = parseFloat($('input[name="total_income_projected"]').val()) || 0;
                var total_income_actual_projected = parseFloat($('input[name="total_income_actual_projected"]')
                    .val()) || 0;
                var total_income_surplus = parseFloat($('input[name="total_income_surplus"]').val()) || 0;

                var total18 = total_income_audited - parseFloat($('#total17').text().trim());
                var total19 = total_income_budget - parseFloat($('#total18').text().trim());
                var total20 = total_income_actual - parseFloat($('#total19').text().trim());
                var total21 = total_income_projected - parseFloat($('#total20').text().trim());
                var total22 = total_income_actual_projected - parseFloat($('#total21').text().trim());
                var total23 = total_income_surplus - parseFloat($('#total22').text().trim());

                // Update td elements with the results
                $('#total180').text(total18.toFixed(2));
                $('#total190').text(total19.toFixed(2));
                $('#total200').text(total20.toFixed(2));
                $('#total210').text(total21.toFixed(2));
                $('#total220').text(total22.toFixed(2));
                $('#total230').text(total23.toFixed(2));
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
            $('#show').on('click', function () {
            if ($('.hidden').is(':visible')) { // Checks if the element is visible
                $('.hidden').hide();          // Hides the element
                $(this).text('Show Proposed / Draft Budget'); // Changes button text to "Show"
            } else {
                $('.hidden').show();          // Shows the element
                $(this).text('Hide Proposed / Draft Budget'); // Changes button text to "Hide"
            }
        });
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
            $('#show').on('click', function () {
            if ($('.hidden').is(':visible')) { // Checks if the element is visible
                $('.hidden').hide();          // Hides the element
                $(this).text('Show Proposed / Draft Budget'); // Changes button text to "Show"
            } else {
                $('.hidden').show();          // Shows the element
                $(this).text('Hide Proposed / Draft Budget'); // Changes button text to "Hide"
            }
        });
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

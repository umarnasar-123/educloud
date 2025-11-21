@extends('layout.finance_main')
@section('title', 'Other Operating Income Report')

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
            font-weight: 600;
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
            font-weight: 700;
        }

        td {
            font-size: 15px !important;
            font-weight: 500;
        }

        .btn-clr {
            background-color: #333f4f;
            color: #fff;
        }

        .btn-clr:hover {
            color: #333f4f;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
        }

        .serial {
            background-color: #333f4f;
            color: #fff;
            border-radius: 60%;
            padding: 6px;
            width: 100px;
            height: 100px;
            font-size: 10px;
        }
    </style>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="#">@yield('title')</a></li>
                </ol>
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
                        <h4 class="text-center title font-weight-bold">@yield('title')</h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ route('other_operating_income-report') }}" method="GET">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #343A40 !important;">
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
                                style="border-bottom: 10px solid #343A40 !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40;">Budget Year</h6>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Financial / Budget Year:</h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        @php
                                            $years = DB::table('acc_financial_year')
                                                ->where('status', 'Active')
                                                ->orderby('id', 'desc')
                                                ->get();
                                            $userprofile = session()->get('userinfo');
                                            $login_userid = $userprofile->emp_id;
                                            $get_emp_data = DB::table('employees')
                                                ->where('emp_id', $login_userid)
                                                ->first();

                                            if (in_array($login_userid, [1002899, 1005211])) {
                                                $institutes = DB::table('acc_institute')->select('*')->get();
                                            } else {
                                                $institutes = DB::table('acc_institute')
                                                    ->select('*')
                                                    ->where('institute_code', $get_emp_data->ums_institute)
                                                    ->get();
                                            }
                                        @endphp
                                        <select name="budget_year" id="budget_year"
                                            class="form-control form_wrapper select2" required>
                                            {{-- <option value="" selected>Select Financial Year</option> --}}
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

                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #343A40 !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40;">Period Range</h6>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Date From</h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        <input type="text" name="from_date" id="check_month_range_to"
                                            class="form-control date-input"
                                            value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Date To</h6>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group mb-3">
                                        <input type="text" name="to_date" id="check_month_range_from"
                                            class="form-control date-input"
                                            value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="calendar-icon2"><i
                                                    class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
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
                        <div class="row mb-3">
                            <div class="col-md-3 d-flex align-items-center">
                                <form action="{{ route('other_operating_income-pdf') }}" method="GET" target="_blank">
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

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">PDF (Other
                                        Operating Income)</button>
                                </form>
                            </div>

                            {{-- <div class="col-md-3 d-flex align-items-center">
                                <form action="{{ url('/acc/collectiondisbursements/report/top/pdf') }}" method="GET"
                                    target="_blank">
                                    <input type="hidden" name="pdf_report_institute_id"
                                        value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                    <input type="hidden" name="pdf_report_department_id"
                                        value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                    <input type="hidden" name="pdf_report_budget_year"
                                        value="{{ $budgetYear != null ? $budgetYear : '' }}">
                                    <input type="hidden" name="pdf_report_from_date"
                                        value="{{ $from_date != null ? $from_date : '' }}">
                                    <input type="hidden" name="pdf_report_to_date"
                                        value="{{ $to_date != null ? $to_date : '' }}">

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">PDF (Other
                                        Operating Income) Top</button>
                                </form>
                            </div> --}}

                            {{-- <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ url('/acc/collectiondisbursements/report/twoyear/pdf') }}"
                                    method="GET" target="_blank">
                                    <input type="hidden" name="pdf_report_institute_id"
                                        value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                    <input type="hidden" name="pdf_report_department_id"
                                        value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                    <input type="hidden" name="pdf_report_budget_year"
                                        value="{{ $budgetYear != null ? $budgetYear : '' }}">
                                    <input type="hidden" name="pdf_report_from_date"
                                        value="{{ $from_date != null ? $from_date : '' }}">
                                    <input type="hidden" name="pdf_report_to_date"
                                        value="{{ $to_date != null ? $to_date : '' }}">

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">PDF (Other
                                        Operating Income) Institute Wise Both Year</button>
                                </form>
                            </div> --}}


                            {{-- <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ url('/acc/collectiondisbursements/report/twoyear/top/pdf') }}"
                                    method="GET" target="_blank">
                                    <input type="hidden" name="pdf_report_institute_id"
                                        value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                    <input type="hidden" name="pdf_report_department_id"
                                        value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                    <input type="hidden" name="pdf_report_budget_year"
                                        value="{{ $budgetYear != null ? $budgetYear : '' }}">
                                    <input type="hidden" name="pdf_report_from_date"
                                        value="{{ $from_date != null ? $from_date : '' }}">
                                    <input type="hidden" name="pdf_report_to_date"
                                        value="{{ $to_date != null ? $to_date : '' }}">

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">PDF (Other
                                        Operating Income) Institute Wise Both Year Top</button>
                                </form>
                            </div> --}}
                        </div>

                        @php
                            $budget_group_account_listing = DB::table('acc_budget_group_accounts')
                                ->where('budget_acc_type_code', 'BDAT0003')
                                ->orderby('budget_group_acc', 'asc')
                                ->get();

                            $th_rowspan = count($budget_group_account_listing);
                        @endphp

                        <form action="{{ route('other_operating_income-store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="budget_year"
                                value="{{ $budgetYear != null ? $budgetYear : '' }}">
                            <input type="hidden" name="company_code"
                                value="{{ $r_comp_code != null ? $r_comp_code : '' }}">

                            <input type="hidden" name="from_date_1" value="{{ date('Y-m-d', strtotime($from_date)) }}">
                            <input type="hidden" name="to_date_1" value="{{ date('Y-m-d', strtotime($to_date)) }}">

                            @if ($show_edit == false)
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right"><button type="submit" name="submitbtn"
                                            value="1" class="btn btn-clr btn-dark ms-3 me-3">Submit</button></div>
                                </div>

                                <table class="table-container">

                                    <thead style="color: #ffffff" class="bg-dark bg-dark">
                                        <tr>
                                            <th rowspan="2">Descriptions</th>
                                            <th rowspan="2">
                                                Budget Income 2024-25
                                            </th>
                                            <th rowspan="2">
                                                Actual Income 2024-25
                                            </th>
                                            <th rowspan="2">
                                                Budget Income 2025-26
                                            </th>
                                            <th rowspan="2">
                                                Surplus ( Deficit )
                                            </th>
                                            <th rowspan="2">
                                                %
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td style="text-align: left;font-weight: 800;" colspan="6">
                                                <span style="font-size: 16px;" class="badge badge-success">
                                                    Hostel Income
                                                </span>
                                            </td>
                                        </tr>

                                        @foreach ($hostel_income as $key => $item)
                                            <tr>
                                                <td style="text-align: left">{{ $item->sno }}. {{ $item->name }}
                                                    <input type="hidden" name="title[]" id="title_{{ $key }}"
                                                        value="{{ $item->name }}" row_index="{{ $key }}">
                                                    <input type="hidden" name="category[]" class="category"
                                                        id="category_{{ $key }}" value="{{ $item->category }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="pre_budget_income[]"
                                                        class="pre_budget_income cal_1"
                                                        id="pre_budget_income_{{ $key }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="actual_income[]"
                                                        class="actual_income inc_1"
                                                        id="actual_income_{{ $key }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="budget_income[]"
                                                        class="budget_income budget_inc_1"
                                                        id="budget_income_{{ $key }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="surplus[]" class="surplus surplus_1"
                                                        id="surplus_{{ $key }}" row_index="{{ $key }}"
                                                        readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="percentage[]"
                                                        class="percentage percentage_1"
                                                        id="percentage_{{ $key }}"
                                                        row_index="{{ $key }}" readonly>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">Total Hostel
                                                Income</td>
                                            <td id="total1" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total2" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total3" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total4" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total5" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left;font-weight: 800;" colspan="6">
                                                <span style="font-size: 16px;" class="badge badge-success">
                                                    Other Fee Income
                                                </span>
                                            </td>
                                        </tr>
                                        {{-- 
                                        @php
                                            $key1 = 0;
                                        @endphp --}}

                                        @foreach ($other_fee_income as $key1 => $item)
                                            {{-- @php
                                                $key1 += $key;
                                            @endphp --}}
                                            <tr>
                                                <td style="text-align: left">{{ ++$key1 }}.
                                                    {{ $item->name }}
                                                    <input type="hidden" name="title[]" value="{{ $item->name }}"
                                                        row_index="{{ $key1 }}">
                                                    <input type="hidden" name="category[]"
                                                        value="{{ $item->category }}" row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="pre_budget_income[]"
                                                        class="pre_budget_income cal_2"
                                                        id="pre_budget_income_{{ $key1 }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="actual_income[]"
                                                        class="actual_income inc_2"
                                                        id="actual_income_{{ $key1 }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="budget_income[]"
                                                        class="budget_income budget_inc_2"
                                                        id="budget_income_{{ $key1 }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="surplus[]" class="surplus surplus_2"
                                                        id="surplus_{{ $key1 }}" row_index="{{ $key1 }}"
                                                        readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="percentage[]"
                                                        class="percentage percentage_2"
                                                        id="percentage_{{ $key1 }}"
                                                        row_index="{{ $key1 }}" readonly>
                                                </td>

                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">Total Other Fee
                                                Income</td>
                                            <td id="total6" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total7" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total8" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total9" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total10" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="text-align: left;font-weight: 800;" colspan="6">
                                                <span style="font-size: 16px;" class="badge badge-success">
                                                    Other Operating Income
                                                </span>
                                            </td>
                                        </tr>

                                        @php
                                            $key2 = 1;
                                        @endphp
                                        @foreach ($other_op_income as $key2 => $item)
                                            @php
                                                $key2 += $key1;
                                            @endphp
                                            <tr>
                                                <td style="text-align: left">{{ $item->sno }}.
                                                    {{ $item->name }}
                                                    <input type="hidden" name="title[]" class="title"
                                                        id="title_{{ $key2 }}" value="{{ $item->name }}"
                                                        row_index="{{ $key2 }}">
                                                    <input type="hidden" name="category[]" class="category"
                                                        id="category_{{ $key2 }}" value="{{ $item->category }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="pre_budget_income[]"
                                                        class="pre_budget_income cal_3"
                                                        id="pre_budget_income_{{ $key2 }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="actual_income[]"
                                                        class="actual_income inc_3"
                                                        id="actual_income_{{ $key2 }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="budget_income[]"
                                                        class="budget_income budget_inc_3"
                                                        id="budget_income_{{ $key2 }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="surplus[]" class="surplus surplus_3"
                                                        id="surplus_{{ $key2 }}" row_index="{{ $key2 }}"
                                                        readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="percentage[]"
                                                        class="percentage percentage_3"
                                                        id="percentage_{{ $key2 }}"
                                                        row_index="{{ $key2 }}" readonly>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">
                                                Total Other Operating Income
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
                                        </tr>

                                        <tr class="bg-info" style="background-color: #333f4f;">
                                            <td
                                                style="color: white; font-weight: 800; font-size: 17px !important; text-align: left;">
                                                Grand Total Other Operating Income</td>
                                            <td id="grand_total1"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total2"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total3"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total4"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total5"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            @else
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right">
                                        <button type="submit" name="submitbtn" value="1"
                                            class="btn btn-dark ms-3 me-3">Update
                                        </button>
                                    </div>
                                </div>

                                @php
                                    $get_budget_year_name = DB::table('acc_financial_year')
                                        ->where('FINANCIAL_YEAR_CODE', $report->budget_year)
                                        ->first();

                                    $get_budget_year_name_1 = isset($get_budget_year_name->financial_year)
                                        ? $get_budget_year_name->financial_year
                                        : '';
                                @endphp

                                <table class="table-container" id="expensesTable">

                                    <thead style="color: #ffffff; font-weight: 700;" class="bg-dark bg-dark">
                                        <tr>
                                            <th rowspan="2">Descriptions</th>
                                            <th rowspan="2">
                                                Budget Income 2024-25
                                            </th>
                                            <th rowspan="2">
                                                Actual Income 2024-25
                                            </th>
                                            <th rowspan="2">
                                                Budget Income 2025-26
                                            </th>
                                            <th rowspan="2">
                                                Surplus ( Deficit )
                                            </th>
                                            <th rowspan="2">
                                                %
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <tr>
                                            <td style="text-align: left;font-weight: 800;" colspan="6">
                                                <span style="font-size: 16px;" class="badge badge-success">
                                                    Hostel Income
                                                </span>
                                            </td>
                                        </tr>


                                        @foreach ($hostel_income_edit as $key => $item)
                                            <input type="hidden" name="id[]" class="id"
                                                id="id_{{ $key }}" value="{{ $item->id }}"
                                                row_index="{{ $key }}">
                                            <tr>

                                                <td style="text-align: left">
                                                    <span class="serial">{{ ++$key }}.</span> {{ $item->title }}
                                                    <input type="hidden" name="title[]" value="{{ $item->title }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="pre_budget_income cal_1"
                                                        name="pre_budget_income[]"
                                                        id="pre_budget_income_{{ $key }}"
                                                        value="{{ $item->pre_budget_income }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="actual_income inc_1"
                                                        name="actual_income[]" id="actual_income_{{ $key }}"
                                                        value="{{ $item->actual_income }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="budget_income budget_inc_1"
                                                        name="budget_income[]" id="budget_income_{{ $key }}"
                                                        value="{{ $item->budget_income }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="surplus surplus_1" name="surplus[]"
                                                        id="surplus_{{ $key }}" value="{{ $item->surplus }}"
                                                        row_index="{{ $key }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="percentage percentage_1"
                                                        name="percentage[]" id="percentage_{{ $key }}"
                                                        value="{{ $item->percentage }}" row_index="{{ $key }}"
                                                        readonly>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">Total Hostel
                                                Income</td>
                                            <td id="total1" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total2" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total3" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total4" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total5" style="color: white; font-weight: 700; text-align: left;">
                                            </td>

                                        <tr>
                                            <td style="text-align: left;font-weight: 800;" colspan="6">
                                                <span style="font-size: 16px;" class="badge badge-success">
                                                    Other Fee Income
                                                </span>
                                            </td>
                                        </tr>

                                        {{-- @php
                                            $key1 = 0;
                                        @endphp --}}

                                        @foreach ($other_fee_income_edit as $key1 => $item)
                                            {{-- @php
                                                $key1 += $key;
                                            @endphp --}}

                                            <input type="hidden" name="id[]" class="id"
                                                id="id_{{ $key1 }}" value="{{ $item->id }}"
                                                row_index="{{ $key1 }}">
                                            <tr>
                                                <td style="text-align: left">
                                                    <span class="serial">{{ ++$key1 }}.</span>
                                                    {{ $item->title }}
                                                    <input type="hidden" name="title[]" value="{{ $item->title }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="pre_budget_income cal_2"
                                                        name="pre_budget_income[]"
                                                        id="pre_budget_income_{{ $key1 }}"
                                                        value="{{ $item->pre_budget_income }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="actual_income inc_2"
                                                        name="actual_income[]" id="actual_income_{{ $key1 }}"
                                                        value="{{ $item->actual_income }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="budget_income budget_inc_2"
                                                        name="budget_income[]" id="budget_income_{{ $key1 }}"
                                                        value="{{ $item->budget_income }}"
                                                        row_index="{{ $key1 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="surplus surplus_2" name="surplus[]"
                                                        id="surplus_{{ $key1 }}" value="{{ $item->surplus }}"
                                                        row_index="{{ $key1 }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="percentage percentage_2"
                                                        name="percentage[]" id="percentage_{{ $key1 }}"
                                                        value="{{ $item->percentage }}"
                                                        row_index="{{ $key1 }}" readonly>
                                                </td>

                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">Total Other Fee
                                                Income</td>
                                            <td id="total6" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total7" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total8" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total9" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="total10" style="color: white; font-weight: 700; text-align: left;">
                                            </td>

                                        <tr>
                                            <td style="text-align: left;font-weight: 800;" colspan="6">
                                                <span style="font-size: 16px;" class="badge badge-success">
                                                    Other Operating Income
                                                </span>d
                                            </td>
                                        </tr>

                                        {{-- @php
                                            $key2 = 1;
                                        @endphp --}}

                                        @foreach ($other_op_income_edit as $key2 => $item)
                                            {{-- @php
                                                $key2 += $key1;
                                            @endphp --}}

                                            <input type="hidden" name="id[]" class="id"
                                                id="id_{{ $key2 }}" value="{{ $item->id }}"
                                                row_index="{{ $key2 }}">
                                            <tr>
                                                <td style="text-align: left">
                                                    <span class="serial">{{ ++$key2 }}.</span>
                                                    {{ $item->title }}
                                                    <input type="hidden" class="title" name="title[]"
                                                        value="{{ $item->title }}" row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="pre_budget_income cal_3"
                                                        name="pre_budget_income[]"
                                                        id="pre_budget_income_{{ $key2 }}"
                                                        value="{{ $item->pre_budget_income }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="actual_income inc_3"
                                                        name="actual_income[]" id="actual_income_{{ $key2 }}"
                                                        value="{{ $item->actual_income }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="budget_income budget_inc_3"
                                                        name="budget_income[]" id="budget_income_{{ $key2 }}"
                                                        value="{{ $item->budget_income }}"
                                                        row_index="{{ $key2 }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="surplus surplus_3" name="surplus[]"
                                                        id="surplus_{{ $key2 }}" value="{{ $item->surplus }}"
                                                        row_index="{{ $key2 }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="percentage percentage_3"
                                                        name="percentage[]" id="percentage_{{ $key2 }}"
                                                        value="{{ $item->percentage }}"
                                                        row_index="{{ $key2 }}" readonly>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">
                                                Total Other Operating Income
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
                                        </tr>

                                        <tr class="bg-info" style="background-color: #333f4f;">
                                            <td
                                                style="color: white; font-weight: 800; font-size: 17px !important; text-align: left;">
                                                Grand Total Other Operating Income
                                            </td>
                                            <td id="grand_total1"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total2"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total3"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total4"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                            <td id="grand_total5"
                                                style="color: white; font-weight: 700; text-align: left;">
                                            </td>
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
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script>
        $(document).ready(function() {
            calculateTotals();

            // Function to calculate totals
            function calculateTotals() {
                // Initialize totals variables
                let total1 = 0;
                let total2 = 0;
                let total3 = 0;
                let total4 = 0;
                let total5 = 0;

                let total6 = 0;
                let total7 = 0;
                let total8 = 0;
                let total9 = 0;
                let total10 = 0;
                let total11 = 0;

                let total12 = 0;
                let total13 = 0;
                let total14 = 0;
                let total15 = 0;

                let grand_total1 = 0;
                let grand_total2 = 0;
                let grand_total3 = 0;
                let grand_total4 = 0;
                let grand_total5 = 0;

                // Calculate totals for each row
                $('tbody tr').each(function() {
                    let row = $(this);

                    let pre_budget_income_1 = parseFloat(row.find('.cal_1').val()) || 0;
                    let pre_budget_income_2 = parseFloat(row.find('.cal_2').val()) || 0;
                    let pre_budget_income_3 = parseFloat(row.find('.cal_3').val()) || 0;

                    let actual_income_1 = parseFloat(row.find('.inc_1').val()) || 0;
                    let actual_income_2 = parseFloat(row.find('.inc_2').val()) || 0;
                    let actual_income_3 = parseFloat(row.find('.inc_3').val()) || 0;

                    let budget_income_1 = parseFloat(row.find('.budget_inc_1').val()) || 0;
                    let budget_income_2 = parseFloat(row.find('.budget_inc_2').val()) || 0;
                    let budget_income_3 = parseFloat(row.find('.budget_inc_3').val()) || 0;

                    let surplus_1 = parseFloat(row.find('.surplus_1').val()) || 0;
                    let surplus_2 = parseFloat(row.find('.surplus_2').val()) || 0;
                    let surplus_3 = parseFloat(row.find('.surplus_3').val()) || 0;

                    let percentage_1 = parseFloat(row.find('.percentage_1').val()) || 0;
                    let percentage_2 = parseFloat(row.find('.percentage_2').val()) || 0;
                    let percentage_3 = parseFloat(row.find('.percentage_3').val()) || 0;

                    // Accumulate Totals
                    total1 += pre_budget_income_1;
                    total2 += actual_income_1;
                    total3 += budget_income_1;
                    total4 += surplus_1;
                    total5 += percentage_1;

                    total6 += pre_budget_income_2;
                    total7 += actual_income_2;
                    total8 += budget_income_2;
                    total9 += surplus_2;
                    total10 += percentage_2;

                    total11 += pre_budget_income_3;
                    total12 += actual_income_3;
                    total13 += budget_income_3;
                    total14 += surplus_3;
                    total15 += percentage_3;

                    grand_total11 = total1 + total6 + total11
                    grand_total12 = total2 + total7 + total12
                    grand_total13 = total3 + total8 + total13
                    grand_total14 = total4 + total9 + total14
                    grand_total15 = total5 + total10 + total15
                });

                // Update totals in the table
                $('#total1').text(total1.toFixed(2));
                $('#total2').text(total2.toFixed(2));
                $('#total3').text(total3.toFixed(2));
                $('#total4').text(total4.toFixed(2));
                $('#total5').text(total5.toFixed(2));

                $('#total6').text(total6.toFixed(2));
                $('#total7').text(total7.toFixed(2));
                $('#total8').text(total8.toFixed(2));
                $('#total9').text(total9.toFixed(2));
                $('#total10').text(total10.toFixed(2));

                $('#total11').text(total11.toFixed(2));
                $('#total12').text(total12.toFixed(2));
                $('#total13').text(total13.toFixed(2));
                $('#total14').text(total14.toFixed(2));
                $('#total15').text(total15.toFixed(2));

                $('#grand_total1').text(grand_total11.toFixed(2));
                $('#grand_total2').text(grand_total12.toFixed(2));
                $('#grand_total3').text(grand_total13.toFixed(2));
                $('#grand_total4').text(grand_total14.toFixed(2));
                $('#grand_total5').text(grand_total15.toFixed(2));
            }

            // Bind change event to inputs
            $('input[type="number"]').on('input', function() {
                calculateTotals();
            });

            $(document).on('keyup',
                '.pre_budget_income ,.actual_income,.budget_income, .surplus,.percentage',
                function() {

                    var index = $(this).attr('row_index');
                    var prebudgetincome = parseFloat($(`#pre_budget_income_${index}`).val()) || 0;
                    var actual = parseFloat($(`#actual_income_${index}`).val()) || 0;
                    var budgetincome = parseFloat($(`#budget_income_${index}`).val()) || 0;

                    console.log({
                        index: index,
                        prebudgetincome: prebudgetincome,
                        actual: actual,
                        budgetincome: budgetincome
                    });

                    var budgettotal = budgetincome - actual;
                    $(`#surplus_${index}`).val(budgettotal);

                    var percentage = ((budgetincome - actual) / actual * 100).toFixed(2);
                    percentage = Math.round(percentage);
                    percentage = isNaN(percentage) ? 0 : percentage;

                    //percentage = `${percentage} %`
                    percentage = `${percentage}`

                    // Append the percentage symbol and update the value
                    $(`#percentage_${index}`).val(percentage);

                    calculateTotals();
                });
        });




        $(document).ready(function() {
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

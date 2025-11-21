@extends('layout.finance_main')
@section('title', 'Budgeted Admissions Report')

@section('main')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        .t-Region-headerItems--title h2 {
            width: 100%;
            display: flex;
            font-weight: 500;
            font-size: 1.0rem;
            line-height: 2.4rem;
            align-items: center;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            border-bottom: 1px solid rgba(0, 0, 0, .075);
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
            display: flex;
            margin-top: -2px;
            text-align: center;
            flex-direction: column;
        }

        .title strong {
            font-weight: 700;
        }

        .title1 {
            display: flex;
            margin-top: 8px;
            font-size: 9px;
            justify-content: space-between;
        }

        .title2 {
            margin-top: 20px;
            text-align: center;
            align-items: center;
            justify-content: center;
        }

        .subtitle {
            font-size: 12px;
            font-weight: 300;
        }

        .sub-subtitle {
            font-size: 11px;
            font-weight: 300;
        }

        .info-grid {
            display: grid;
            font-size: 10px;
            margin-left: 5px;
            margin-top: 10px;
            align-items: center;
            justify-content: center;
            grid-template-columns: 2fr 1fr;
        }

        .info-grid div {
            text-align: left;
            margin-top: 15px;
            font-size: 10px;
        }

        .info-grid div:last-child {
            font-size: 10px;
            margin-top: 25px;
        }

        .table-container {
            width: 100%;
            font-size: 10px;
            margin-top: 2px;
            margin-left: 2px;
            overflow: hidden;
            margin-right: 2px text-align: center;
        }

        .table-container th {
            padding: 3px;
            font-weight: 500;
            border: 1px solid #fff;
            font-size: 15px !important;
        }

        .table-container td {
            padding: 3px;
            font-size: 9px;
            border: 1px solid black;
        }

        .table-container tfoot th {
            font-size: 9px;
            border: 2px solid black;
        }

        .signature-container {
            display: flex;
            margin-top: 50px;
            margin-left: 20px;
            margin-right: 20px;
            flex-direction: row;
        }

        .signature {
            width: 30%;
            text-align: center;
        }

        .signature-name {
            margin-top: 5px;
        }

        .remarks {
            font-size: 9px;
            margin-top: 20px;
        }

        .remarks-p {
            padding: 10px;
            font-size: 9px;
            margin-top: 5px;
            border: 1px solid #000;
        }

        .border {
            border: 1px solid #000;
        }

        th {
            font-weight: 500;
            font-size: 15px !important;
        }

        td {
            font-weight: 500;
            font-size: 15px !important;
        }

        table thead tr {
            color: #fff;
            font-weight: 500;
            background: #000;
        }

        .bestSellerRgt {
            font-size: 14px;
            float: left !important;
            color: #fff !important;
            margin-top: 0px !important;
            position: relative !important;
            background: #00c282 !important;
            padding: 2px 20px 2px 10px !important;
        }

        .bestSellerRgt:after {
            top: 0;
            width: 0;
            right: 0;
            height: 0;
            content: '';
            position: absolute;
            border-right: 13px solid #fff;
            border-top: 14px solid transparent;
            border-bottom: 13px solid transparent;
        }

        .table-div {
            overflow: auto;
            height: 500px;
        }

        .table-div thead {
            position: sticky;
            top: 0;
            background-color: #fff;
            /* Aap background color change kar sakte hain */
            z-index: 1;
            /* Ensure the header is on top */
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
                    <li class="breadcrumb-item active"><a href="#">@yield('title') </a></li>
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
                        <h4 class="text-center title font-weight-bold">@yield('title')</h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ route('budgetadmission-create') }}" method="GET">

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #000 !important;">
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                </div>
                                <div class="col-md-4">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select class="form-select form-control select2" id="comp_code" name="company_code">
                                        <option value="">--------- Select Company ---------</option>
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
                                style="border-bottom: 10px solid #000 !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #000;">Budget Year / Institute</h6>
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

                                <input type="hidden" name="department_code">

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold">Institute</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select name="institute_code" id="check_assign_institute"
                                        class="form-control form_wrapper select2" required>
                                        <option value="" disabled selected>--------- Select Institute ---------
                                        </option>
                                        @foreach ($institutes as $item)
                                            <option value="{{ $item->institute_code }}"
                                                @if ($r_institute_id == $item->institute_code) selected @endif>
                                                {{ $item->institute_code . ' (' . $item->institute_name . ')' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #000 !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #000;">Period Range</h6>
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
                                    <button type="submit" class="btn btn-dark btn-lg" name="submitbtn" value="submit">
                                        Go
                                    </button>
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

                        <div class="row mt-2">

                            <div class="col-md-3 d-flex align-items-center">
                                <form action="{{ route('budgetadmission-pdf') }}" method="GET" target="_blank">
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

                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">
                                        PDF (Budgeted Admission Reports)</button>
                                </form>
                            </div>

                            <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ route('budgetadmissiontop-pdf') }}" method="GET" target="_blank">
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

                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">
                                        PDF (Budgeted Admission Reports) Top</button>
                                </form>
                            </div>

                            {{-- <div class="col-md-3 d-flex align-items-center">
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

                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">
                                        PDF (Collection & Disbursements) Institute Wise Both Year
                                    </button>
                                </form>
                            </div> --}}

                            {{-- <div class="col-md-3 d-flex align-items-center">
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

                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">
                                        PDF (Collection & Disbursements) Institute Wise Both Year Top
                                    </button>
                                </form>
                            </div> --}}

                        </div>

                        <form action="{{ route('budgetadmission-store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="institute_code"
                                value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                            <input type="hidden" name="budget_year"
                                value="{{ $budgetYear != null ? $budgetYear : '' }}">
                            <input type="hidden" name="company_code"
                                value="{{ $r_comp_code != null ? $r_comp_code : '' }}">
                            <input type="hidden" name="department_code"
                                value="{{ $r_department_id != null ? $r_department_id : '' }}">
                            <input type="hidden" name="from_date_1" value="{{ date('Y-m-d', strtotime($from_date)) }}">
                            <input type="hidden" name="to_date_1" value="{{ date('Y-m-d', strtotime($to_date)) }}">

                            @if ($show_edit == false)
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right">
                                        <button type="submit" name="submitbtn" value="1"
                                            class="btn btn-dark ms-3 me-3">
                                            Submit
                                        </button>
                                    </div>
                                </div>

                                <div class="table-div">
                                    <table class="table-container">
                                        <thead>
                                            <tr>
                                                <th class="header_sticky text-nowrap">Programs</th>
                                                <th class="header_sticky text-nowrap">Budget Fall</th>
                                                <th class="header_sticky text-nowrap">Budget Spring</th>
                                                <th class="header_sticky text-nowrap">Budgeted Admission</th>
                                                <th class="header_sticky text-nowrap">Actual Fall</th>
                                                <th class="header_sticky text-nowrap">Projected Spring</th>
                                                <th class="header_sticky text-nowrap">Actual & Projected</th>
                                                <th class="header_sticky text-nowrap">Increase</th>
                                                <th class="header_sticky text-nowrap">Decrease</th>
                                                <th class="header_sticky text-nowrap">Fee Fall</th>
                                                <th class="header_sticky text-nowrap">Fee Spring</th>
                                                <th class="header_sticky text-nowrap">Spring 1st Semester</th>
                                                <th class="header_sticky text-nowrap">Total</th>
                                                <th class="header_sticky text-nowrap">Surplus Fall</th>
                                                <th class="header_sticky text-nowrap">Surplus Spring</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($budget_program_listing as $key => $item)
                                                <tr>
                                                    <td style="text-align: left"><span
                                                            class="bestSellerRgt text-nowrap">{{ ++$key }}.
                                                            {{ $item->program_short_name }}</span>
                                                        <input type="hidden" name="programs_id[]"
                                                            value="{{ $item->program_id }}">
                                                        <input type="hidden" name="programs[]"
                                                            value="{{ $item->program_short_name }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="budget_fall[]" class="budget_fall"
                                                            id="budget_fall{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="budget_spring[]"
                                                            class="budget_spring" id="budget_spring{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="budget_admission[]"
                                                            class="budget_admission"
                                                            id="budget_admission{{ $key }}"
                                                            row_index="{{ $key }}" value="" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="actual_fall[]" class="actual_fall"
                                                            id="actual_fall{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="projected_spring[]"
                                                            class="projected_spring"
                                                            id="projected_spring{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="actual_projected[]"
                                                            class="actual_projected"
                                                            id="actual_projected{{ $key }}"
                                                            row_index="{{ $key }}" value="" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="increase[]" class="increase"
                                                            id="increase{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="decrease[]" class="decrease"
                                                            id="decrease{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="fee_fall[]" class="fee_fall"
                                                            id="fee_fall{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="fee_spring[]" class="fee_spring"
                                                            id="fee_spring{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="spring_1st_semester[]"
                                                            class="spring_1st_semester"
                                                            id="spring_1st_semester{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="total[]" class="total"
                                                            id="total{{ $key }}"
                                                            row_index="{{ $key }}" value="">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="surplus_fall[]" class="surplus_fall"
                                                            id="surplus_fall{{ $key }}"
                                                            row_index="{{ $key }}" value="" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="surplus_spring[]"
                                                            class="surplus_spring" id="surplus_spring{{ $key }}"
                                                            row_index="{{ $key }}" value="" readonly>
                                                    </td>
                                                </tr>
                                            @endforeach

                                            <tr style="background-color: #333f4f;" class="submit_total_val">
                                                <td style="font-weight:bold;text-align: right;color: white;">
                                                    Total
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
                                                <td id="total8"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total9"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total10"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total11"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total12"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total13"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total14"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="font-weight:bold;text-align: right">Karachi</td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                            </tr>

                                            <tr>
                                                <td style="font-weight:bold;text-align: right">Islamabad</td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right"><button type="submit" name="submitbtn"
                                            value="1" class="btn btn-dark ms-3 me-3">Update</button></div>
                                </div>
                                @php
                                    $get_budget_year_name = DB::table('acc_financial_year')
                                        ->where('FINANCIAL_YEAR_CODE', $report->budget_year)
                                        ->first();
                                    $get_budget_year_name_1 = isset($get_budget_year_name->financial_year)
                                        ? $get_budget_year_name->financial_year
                                        : '';
                                @endphp

                                <div class="table-div">

                                    <table class="table-container">

                                        <thead>
                                            <tr>
                                                <th class="header_sticky text-nowrap">Programs</th>
                                                <th class="header_sticky text-nowrap">Budget Fall</th>
                                                <th class="header_sticky text-nowrap">Budget Spring</th>
                                                <th class="header_sticky text-nowrap">Budgeted Admission</th>
                                                <th class="header_sticky text-nowrap">Actual Fall</th>
                                                <th class="header_sticky text-nowrap">Projected Spring</th>
                                                <th class="header_sticky text-nowrap">Actual & Projected</th>
                                                <th class="header_sticky text-nowrap">Increase</th>
                                                <th class="header_sticky text-nowrap">Decrease</th>
                                                <th class="header_sticky text-nowrap">Fall Fee</th>
                                                <th class="header_sticky text-nowrap">Spring Fee</th>
                                                <th class="header_sticky text-nowrap">Spring 1st Semester</th>
                                                <th class="header_sticky text-nowrap">Total</th>
                                                <th class="header_sticky text-nowrap">Surplus Fall</th>
                                                <th class="header_sticky text-nowrap">Surplus Spring</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($reportItems as $key => $item)
                                                <tr>
                                                    <td style="text-align: left">
                                                        <span class="bestSellerRgt text-nowrap">{{ ++$key }}.
                                                            {{ $item->programs }}
                                                        </span>
                                                        <input type="hidden" name="programs_id[]"
                                                            value="{{ $item->programs_id }}">
                                                        <input type="hidden" name="programs[]"
                                                            value="{{ $item->programs }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="budget_fall[]" class="budget_fall"
                                                            id="budget_fall{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->budget_fall }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="budget_spring[]"
                                                            class="budget_spring" id="budget_spring{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->budget_spring }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="budget_admission[]"
                                                            class="budget_admission"
                                                            id="budget_admission{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->budget_admission }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="actual_fall[]" class="actual_fall"
                                                            id="actual_fall{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->actual_fall }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="projected_spring[]"
                                                            class="projected_spring"
                                                            id="projected_spring{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->projected_spring }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="actual_projected[]"
                                                            class="actual_projected"
                                                            id="actual_projected{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->actual_projected }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="increase[]" class="increase"
                                                            id="increase{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->increase }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="decrease[]" class="decrease"
                                                            id="decrease{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->decrease }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="fee_fall[]" class="fee_fall"
                                                            id="fee_fall{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->fee_fall }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="fee_spring[]" class="fee_spring"
                                                            id="fee_spring{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->fee_spring }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="spring_1st_semester[]"
                                                            class="spring_1st_semester"
                                                            id="spring_1st_semester{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->spring_1st_semester }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="total[]" class="total"
                                                            id="total{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->total }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="surplus_fall[]" class="surplus_fall"
                                                            id="surplus_fall{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->surplus_fall }}" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="surplus_spring[]"
                                                            class="surplus_spring"
                                                            id="surplus_spring{{ $key }}"
                                                            row_index="{{ $key }}"
                                                            value="{{ $item->surplus_spring }}" readonly>
                                                    </td>
                                                </tr>
                                            @endforeach

                                            <tr style="background-color: #333f4f;" class="update_total_val">
                                                <td style="font-weight:bold;text-align: right;color: white;">Total</td>
                                                <td id="total15"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total16"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total17"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total18"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total19"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total20"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total21"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total22"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total23"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total24"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total25"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total26"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total27"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                                <td id="total28"
                                                    style="font-weight:bold;text-align: left;color: white;">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="font-weight:bold;text-align: right">Karachi</td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                            </tr>

                                            <tr>
                                                <td style="font-weight:bold;text-align: right">Islamabad</td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                                <td id="total" style="font-weight:bold;text-align: left"></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>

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
    <!-- Keep only one jQuery script to avoid conflicts -->
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}


    <script>
        $(document).on('keyup',
            '.budget_fall, .budget_spring, .budget_admission, .actual_fall, .projected_spring, .actual_projected, .increase, .decrease, .fee_fall, .fee_spring, .spring_1st_semester, .total, .surplus_fall, .surplus_spring',
            function() {
                // Get the row index from the row_index attribute
                let rowIndex = $(this).attr('row_index');

                let BudgetFall = parseFloat($(`#budget_fall${rowIndex}`).val()) || 0;
                let BudgetSpring = parseFloat($(`#budget_spring${rowIndex}`).val()) || 0;
                let BudgetAdmission = parseFloat($(`#budget_admission${rowIndex}`).val()) || 0;
                let actualFall = parseFloat($(`#actual_fall${rowIndex}`).val()) || 0;
                let actualProjectedSpring = parseFloat($(`#projected_spring${rowIndex}`).val()) || 0;
                let actualProjected = parseFloat($(`#actual_projected${rowIndex}`).val()) || 0;
                let increase = parseFloat($(`#increase${rowIndex}`).val()) || 0;
                let decrease = parseFloat($(`#decrease${rowIndex}`).val()) || 0;
                let fee_fall = parseFloat($(`#fee_fall${rowIndex}`).val()) || 0;
                let fee_spring = parseFloat($(`#fee_spring${rowIndex}`).val()) || 0;
                let spring_1st_semester = parseFloat($(`#spring_1st_semester${rowIndex}`).val()) || 0;
                let total = parseFloat($(`#total${rowIndex}`).val()) || 0;
                let surplus_fall = parseFloat($(`#surplus_fall${rowIndex}`).val()) || 0;
                let surplus_spring = parseFloat($(`#surplus_spring${rowIndex}`).val()) || 0;

                console.log(
                    `BudgetFall: ${BudgetFall}, BudgetSpring: ${BudgetSpring}, BudgetAdmission: ${BudgetAdmission}`
                );

                let totalBudgetFallSpring = BudgetFall + BudgetSpring;
                let totalActualFallSpring = actualFall + actualProjectedSpring;

                let totalSemester = fee_fall + fee_spring + spring_1st_semester;

                let totalIncrease = Math.round(actualProjected - BudgetAdmission);
                let totalDecrease = Math.round((totalIncrease / BudgetAdmission) * 100);
                let totalSurplusFall = Math.round((actualFall - BudgetFall) * fee_fall / 1000);
                let totalSurplusSpring = Math.round(((fee_spring) * (actualFall - BudgetFall) + ((spring_1st_semester *
                    (actualProjectedSpring - BudgetSpring)))) / 1000);

                console.log(totalIncrease, 'totalIncrease', BudgetAdmission, 'BudgetAdmission');

                let totalBudgetAmount = BudgetFall + BudgetSpring + BudgetAdmission;

                // console.log(
                //     `BudgetAdmission: ${BudgetAdmission}, BudgetAdmissionAmount: ${BudgetAdmissionAmount}, actualAdmission: ${actualAdmission}, totalBudgetAdmissionAmount: ${totalBudgetAdmissionAmount}, totalBudgetActualAmount: ${totalBudgetActualAmount}`
                // );

                // Set the total value in the corresponding total input field
                $(`#budget_admission${rowIndex}`).val(totalBudgetFallSpring);
                $(`#actual_projected${rowIndex}`)
                    .val(totalActualFallSpring);
                $(`#total${rowIndex}`).val(totalSemester);
                // $(`#total${rowIndex}`).val(totalBudgetActualAmount);
                $(`#increase${rowIndex}`).val(totalIncrease);
                $(`#decrease${rowIndex}`).val(totalDecrease);
                $(
                    `#surplus_fall${rowIndex}`).val(totalSurplusFall);
                $(`#surplus_spring${rowIndex}`).val(
                    totalSurplusSpring);

                //calculateTotals();
            });

        $(document).ready(function() {
            function calculateTotals() {
                let totalBudgetAdmission = 0;
                let totalBudgetFall = 0;
                let totalBudgetSpring = 0;
                let totalBudgetAmount = 0;
                let totalActualProjected = 0;
                let totalActualFall = 0;
                let totalActualSpring = 0;
                let totalProjectedSpring = 0;
                let totalIncrease = 0;
                let totalDecrease = 0;
                let totalFallFee = 0;
                let totalSpringFee = 0;
                let totalSpringSemester1st = 0;
                let totalOverall = 0;
                let totalActualAdmission = 0;
                let totalsurplusFall = 0;
                let totalsurplusSpring = 0;

                // Iterate over each row and calculate totals
                $('tr').each(function() {
                    const budget_fall = parseFloat($(this).find('.budget_fall').val()) || 0;
                    const budget_spring = parseFloat($(this).find('.budget_spring').val()) || 0;
                    const budget_admission = parseFloat($(this).find('.budget_admission').val()) || 0;
                    const actual_fall = parseFloat($(this).find('.actual_fall').val()) || 0;
                    const projected_spring = parseFloat($(this).find('.projected_spring').val()) || 0;
                    const actual_projected = parseFloat($(this).find('.actual_projected').val()) || 0;
                    const increase = parseFloat($(this).find('.increase').val()) || 0;
                    const decrease = parseFloat($(this).find('.decrease').val()) || 0;
                    const fee_fall = parseFloat($(this).find('.fee_fall').val()) || 0;
                    const fee_spring = parseFloat($(this).find('.fee_spring').val()) || 0;
                    const spring_1st_semester = parseFloat($(this).find('.spring_1st_semester')
                        .val()) || 0;
                    const total = parseFloat($(this).find('.total').val()) || 0;
                    const surplusFall = parseFloat($(this).find('.surplus_fall').val()) || 0;
                    const surplusSpring = parseFloat($(this).find('.surplus_spring').val()) || 0;

                    totalBudgetAdmission += budget_admission;
                    totalBudgetFall += budget_fall;
                    totalBudgetSpring += budget_spring;
                    // totalBudgetAmount += budget_amount;
                    totalActualProjected += actual_projected;
                    totalActualFall += actual_fall;
                    totalProjectedSpring += projected_spring;
                    // totalActualAmount += actual_amount;
                    totalIncrease += increase;
                    totalDecrease += decrease;
                    totalFallFee += fee_fall;
                    totalSpringFee += fee_spring;
                    totalSpringSemester1st += spring_1st_semester;
                    totalOverall += total;
                    totalsurplusFall += surplusFall;
                    totalsurplusSpring += surplusSpring;

                    console.log(
                        `Budget: ${totalBudgetAdmission}, Actual: ${totalActualAdmission}, Total: ${totalOverall}`
                    );

                });

                // Update the footer row with totals
                $('.submit_total_val #total1').text(totalBudgetFall.toFixed(2));
                $('.submit_total_val #total2').text(totalBudgetSpring.toFixed(2));
                $('.submit_total_val #total3').text(totalBudgetAdmission);
                // $('.submit_total_val #total4').text(totalBudgetAmount.toFixed(2));
                $('.submit_total_val #total4').text(totalActualFall.toFixed(2));
                $('.submit_total_val #total5').text(totalProjectedSpring.toFixed(2));
                $('.submit_total_val #total6').text(totalActualAdmission.toFixed(2));
                // $('.submit_total_val #total8').text(totalActualAmount.toFixed(2));
                $('.submit_total_val #total7').text(totalIncrease.toFixed(2));
                $('.submit_total_val #total8').text(totalDecrease.toFixed(2));
                $('.submit_total_val #total9').text(totalFallFee.toFixed(2));
                $('.submit_total_val #total10').text(totalSpringFee.toFixed(2));
                $('.submit_total_val #total11').text(totalSpringSemester1st.toFixed(2));
                $('.submit_total_val #total12').text(totalOverall.toFixed(2));
                $('.submit_total_val #total13').text(totalsurplusFall.toFixed(2));
                $('.submit_total_val #total14').text(totalsurplusSpring.toFixed(2));

                $('.update_total_val #total15').text(totalBudgetFall);
                $('.update_total_val #total16').text(totalBudgetSpring.toFixed(2));
                $('.update_total_val #total17').text(totalBudgetAdmission.toFixed(2));
                // $('.update_total_val #total19').text(totalBudgetAmount.toFixed(2));
                $('.update_total_val #total18').text(totalActualFall.toFixed(2));
                $('.update_total_val #total19').text(totalProjectedSpring.toFixed(2));
                $('.update_total_val #total20').text(totalActualAdmission.toFixed(2));
                // $('.update_total_val #total23').text(totalActualAmount.toFixed(2));
                $('.update_total_val #total21').text(totalIncrease.toFixed(2));
                $('.update_total_val #total22').text(totalDecrease.toFixed(2));
                $('.update_total_val #total23').text(totalFallFee.toFixed(2));
                $('.update_total_val #total24').text(totalSpringFee.toFixed(2));
                $('.update_total_val #total25').text(totalSpringSemester1st.toFixed(2));
                $('.update_total_val #total26').text(totalOverall.toFixed(2));
                $('.update_total_val #total27').text(totalsurplusFall.toFixed(2));
                $('.update_total_val #total28').text(totalsurplusSpring.toFixed(2));
            }

            $('input').on('input', function() {
                let rowIndex = $(this).attr('row_index');
                if (!rowIndex) {
                    console.error('row_index is missing or undefined');
                } else {
                    console.log(`Processing row ${rowIndex}`);
                }
                calculateTotals();
            });

            // // Recalculate totals when input values change
            // $('input').on('input', calculateTotals);

            // // Initial calculation on page load
            calculateTotals();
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

@extends('layout.finance_main')
@section('title', 'Other Non Operating Income Report')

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
            background-color: #00c282;
            color: #fff;
        }

        .btn-clr:hover {
            color: #00c282;
            background: #fff;
            border: 1px solid #00c282;
            transition: 0.8s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 5px 5px 0 #00c282, 0 5px 2px 0 #00c282;
        }

        .serial {
            background-color: #333f4f;
            color: #fff;
            border-radius: 60%;
            padding: 6px;
            width: 20px;
            height: 20px;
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
                        <form action="{{ route('other_non_operating_income-report') }}" method="GET">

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
                        <div class="row mt-4">
                            <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ route('other_non_operating_income-top-pdf') }}" method="GET"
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

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">
                                        Top PDF (Other Non Operating Income)
                                    </button>
                                </form>
                            </div>

                            <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ route('other_non_operating_income-pdf') }}" method="GET"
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

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">
                                        Year Wise PDF (Other Non Operating Income)
                                    </button>
                                </form>
                            </div>

                            <div class="col-md-2 d-flex align-items-center">
                                <button type="button" id="addRow" class="btn btn-clr">
                                    Add Row
                                </button>
                            </div>

                        </div>

                        @php
                            $budget_group_account_listing = DB::table('acc_budget_group_accounts')
                                ->where('budget_acc_type_code', 'BDAT0003')
                                ->orderby('budget_group_acc', 'asc')
                                ->get();

                            $th_rowspan = count($budget_group_account_listing);
                        @endphp

                        <form action="{{ route('other_non_operating_income-store') }}" method="POST">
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
                                            <th>S.No.</th>
                                            <th>Descriptions</th>
                                            <th>Budget Income 2023-24</th>
                                            <th>Actual Income 2023-24</th>
                                            <th>Budget Income 2024-25</th>
                                            <th>Surplus ( Deficit )</th>
                                            <th>%</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="incomeTable">

                                        <tr class="incomeRow">
                                            <td class="serial">1</td>
                                            <td>
                                                <input type="hidden" name="keyIndex[]" class="description"
                                                    id="keyIndex_{{ $key }}" row_index="{{ $key }}"
                                                    value="{{ ++$key }}">
                                                <input type="text" name="description[]" class="description"
                                                    id="description_{{ $key }}"
                                                    row_index="{{ $key }}">
                                            </td>
                                            <td>
                                                <input type="number" name="pre_budget_income[]"
                                                    class="pre_budget_income" id="pre_budget_income_{{ $key }}"
                                                    row_index="{{ $key }}">
                                            </td>
                                            <td>
                                                <input type="number" name="actual_income[]" class="actual_income"
                                                    id="actual_income_{{ $key }}"
                                                    row_index="{{ $key }}">
                                            </td>
                                            <td>
                                                <input type="number" name="budget_income[]" class="budget_income"
                                                    id="budget_income_{{ $key }}"
                                                    row_index="{{ $key }}">
                                            </td>
                                            <td>
                                                <input type="number" name="surplus[]" class="surplus"
                                                    id="surplus_{{ $key }}" row_index="{{ $key }}"
                                                    readonly>
                                            </td>
                                            <td>
                                                <input type="text" name="percentage[]" class="percentage"
                                                    id="percentage_{{ $key }}" row_index="{{ $key }}"
                                                    readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger removeRow">X</button>
                                            </td>
                                        </tr>

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">Total</td>
                                            <td id="" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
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
                                            <td id="" style="color: white; font-weight: 700; text-align: left;">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            @else
                                <div class="row">
                                    @csrf
                                    <div class="col-md-10"></div>
                                    <div class="col-md-2 text-right">
                                        <button type="submit" name="submitbtn" value="1"
                                            class="btn btn-dark ms-3 me-3">
                                            Update
                                        </button>
                                    </div>
                                </div>

                                {{-- @php
                                    $get_budget_year_name = DB::table('acc_financial_year')
                                        ->where('FINANCIAL_YEAR_CODE', $report->budget_year)
                                        ->first();

                                    $get_budget_year_name_1 = isset($get_budget_year_name->financial_year)
                                        ? $get_budget_year_name->financial_year
                                        : '';
                                @endphp --}}

                                <table class="table-container" id="expensesTable">

                                    <thead style="color: #ffffff; font-weight: 700;" class="bg-dark bg-dark">
                                        <tr>
                                            {{-- <th>S.No.</th> --}}
                                            <th>Descriptions</th>
                                            <th>Budget Income 2023-24</th>
                                            <th>Actual Income 2023-24</th>
                                            <th>Budget Income 2024-25</th>
                                            <th>Surplus ( Deficit )</th>
                                            <th>%</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="incomeTable">

                                        @foreach ($reportItems as $key => $item)
                                            <input type="hidden" name="id" class="id"
                                                id="id_{{ $key }}" value="{{ $item->id }}"
                                                row_index="{{ $key }}">
                                            <tr class="incomeRow" data-id="{{ $item->id }}">
                                                {{-- <td style="text-align: left">
                                                    <span class="serial">{{ ++$key }}.</span> {{ $item->title }}
                                                    <input type="hidden" name="title[]" value="{{ $item->title }}"
                                                        row_index="{{ $key }}">
                                                </td> --}}
                                                {{-- <td class="serial">1</td> --}}
                                                <td>
                                                    <input type="text" class="description" name="description[]"
                                                        id="description_{{ $key }}"
                                                        value="{{ $item->description }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="pre_budget_income"
                                                        name="pre_budget_income[]"
                                                        id="pre_budget_income_{{ $key }}"
                                                        value="{{ $item->pre_budget_income }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="actual_income" name="actual_income[]"
                                                        id="actual_income_{{ $key }}"
                                                        value="{{ $item->actual_income }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="budget_income" name="budget_income[]"
                                                        id="budget_income_{{ $key }}"
                                                        value="{{ $item->budget_income }}"
                                                        row_index="{{ $key }}">
                                                </td>
                                                <td>
                                                    <input type="text" class="surplus" name="surplus[]"
                                                        id="surplus_{{ $key }}" value="{{ $item->surplus }}"
                                                        row_index="{{ $key }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="percentage " name="percentage[]"
                                                        id="percentage_{{ $key }}"
                                                        value="{{ $item->percentage }}" row_index="{{ $key }}"
                                                        readonly>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger removeRow">X</button>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr class="bg-cyan" style="background-color: #333f4f;">
                                            <td style="color: white; font-weight: 700; text-align: left;">Total</td>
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
                                            <td id="" style="color: white; font-weight: 700; text-align: left;">
                                            </td>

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

            // Calculate totals for each row
            $('tbody tr').each(function() {
                let row = $(this);
                let pre_budget_income_1 = parseFloat(row.find('.pre_budget_income').val()) || 0;

                let actual_income_1 = parseFloat(row.find('.actual_income').val()) || 0;

                let budget_income_1 = parseFloat(row.find('.budget_income').val()) || 0;

                let surplus_1 = parseFloat(row.find('.surplus').val()) || 0;

                let percentage_1 = parseFloat(row.find('.percentage').val()) || 0;

                // Accumulate totals
                total1 += pre_budget_income_1;
                total2 += actual_income_1;
                total3 += budget_income_1;
                total4 += surplus_1;
                total5 += percentage_1;

                total6 += pre_budget_income_1;
                total7 += actual_income_1;
                total8 += budget_income_1;
                total9 += surplus_1;
                total10 += percentage_1;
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
        }

        // Bind change event to inputs
        $('input[type="number"]').on('input', function() {
            calculateTotals();
        });
    </script>

    <script>
        $(document).ready(function() {
            // Function to update serial numbers
            function updateSerialNumbers() {
                $(".incomeRow").each(function(index) {
                    $(this).find(".serial").text(index + 1);
                    $(this).find("input").each(function() {
                        let fieldName = $(this).attr("name").replace(/\[\d+\]/, `[${index}]`);
                        $(this).attr("name", fieldName);
                        $(this).attr("id", fieldName.replace(/\[\]/g, "_" + index));
                        $(this).attr("row_index", index);
                    });
                });
            }

            // Add Row Function (Total row se pehle add karega)
            $("#addRow").click(function() {
                let newRow = $(".incomeRow:first").clone();
                newRow.find("input").val(""); // Clear input values
                newRow.find(".surplus, .percentage").prop("readonly",
                    true); // Ensure surplus and percentage stay readonly

                $("#incomeTable tr:last").before(newRow); // Insert before the Total row
                updateSerialNumbers();
            });


            $("#incomeTable").on("click", ".removeRow", function() {
                let row = $(this).closest(".incomeRow");
                let incomeId = row.data("id"); // Row ka ID jo database se aaya hai

                if ($(".incomeRow").length > 1) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "/acc/other-non-operating-income/report/delete/" +
                                    incomeId, // Laravel delete route
                                type: "DELETE",
                                method: "GET",
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr("content"),
                                },
                                success: function(response) {
                                    if (response.success) {
                                        row.remove();
                                        updateSerialNumbers();

                                        // Success message
                                        Swal.fire({
                                            title: "Deleted!",
                                            text: "The record has been deleted.",
                                            icon: "success",
                                            timer: 3000,
                                            showConfirmButton: false
                                        });
                                    } else {
                                        Swal.fire("Error!", "Failed to delete record.",
                                            "error");
                                    }
                                },
                                error: function() {
                                    Swal.fire("Error!", "Something went wrong.",
                                        "error");
                                },
                            });
                        }
                    });
                } else {
                    Swal.fire("Warning!", "At least one row is required.", "warning");
                }
            });
        });
    </script>


    <script>
        $(document).on('keyup',
            '.pre_budget_income, .actual_income, .budget_income, .surplus, .percentage',
            function() {

                var index = $(this).attr('row_index');
                var prebudgetincome = parseFloat($(`#pre_budget_income_${index}`).val()) || 0;
                var actual = parseFloat($(`#actual_income_${index}`).val()) || 0;
                var budgetincome = parseFloat($(`#budget_income_${index}`).val()) || 0;

                // console.log({
                //     index: index,
                //     prebudgetincome: prebudgetincome,
                //     actual: actual,
                //     budgetincome: budgetincome
                // });

                var budgettotal = budgetincome - actual;
                $(`#surplus_${index}`).val(budgettotal);

                var percentage = ((budgetincome - actual) / actual * 100).toFixed(2);
                percentage = Math.round(percentage);
                percentage = isNaN(percentage) ? 0 : percentage;

                percentage = `${percentage}`

                // Append the percentage symbol and update the value
                $(`#percentage_${index}`).val(percentage);

                calculateTotals();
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

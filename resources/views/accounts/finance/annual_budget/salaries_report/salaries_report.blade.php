@extends('layout.finance_main')
@section('title', 'Salaries Report')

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

    @php
        $bud = DB::table('acc_financial_year')->where('financial_year_code', $budget_year)->first();
    @endphp

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Salaries Report</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active"><a href="#">Salaries Report </a></li>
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
                        <h4 class="text-center title font-weight-bold">Salaries Report</h4>
                    </div>

                    {{-- container --}}

                    <div class="">
                        <form action="{{ url('/acc/salaries/report') }}" method="GET">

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
                                                <option value="{{ $year->financial_year_code }}"
                                                    @if ($budget_year == $year->financial_year_code) selected @endif>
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
                                    <h6 class="mb-0 font-weight-bold">Institue</h6>
                                </div>
                                <div class="col-sm-4">
                                    <select name="institute_code" id="check_assign_institute"
                                        class="form-control form_wrapper select2" required>
                                        <option value="" disabled selected>Select</option>
                                        @foreach ($institutes as $item)
                                            <option value="{{ $item->institute_code }}"
                                                @if ($r_institute_id == $item->institute_code) selected @endif>
                                                {{ $item->institute_code . ' (' . $item->institute_name . ')' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" name="department_code">
                                <!-- Period Range Row -->
                            </div>
                            <div class="row mb-2 align-items-center">
                                <div class="col-sm-2">
                                    <button type="submit" class="btn btn-dark btn-lg" name="submitbtn"
                                        value="submit">Go</button>
                                </div>
                            </div>
                        </form>
                        <div class="row mb-3">
                            <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ url('/acc/salaries/report/pdf') }}" method="GET" target="_blank">
                                    <input type="hidden" name="pdf_report_institute_id"
                                        value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                    <input type="hidden" name="pdf_report_department_id"
                                        value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                    <input type="hidden" name="pdf_report_budget_year"
                                        value="{{ $budget_year != null ? $budget_year : '' }}">
                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF</button>
                                </form>
                            </div>

                            <div class="col-md-4 d-flex align-items-center">
                                <form action="{{ url('/acc/proposedannualbudget/salaries-top-report/pdf') }}"
                                    method="GET" target="_blank">
                                    <input type="hidden" name="pdf_report_institute_id"
                                        value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                    <input type="hidden" name="pdf_report_department_id"
                                        value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                    <input type="hidden" name="pdf_report_budget_year"
                                        value="{{ $budget_year != null ? $budget_year : '' }}">


                                    <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF Top</button>
                                </form>
                            </div>
                        </div>

                        @php
                            $budget_group_account_listing = DB::table('acc_budget_group_accounts')
                                ->where('budget_acc_type_code', 'BDAT0003')
                                ->orderby('budget_group_acc', 'asc')
                                ->get();
                            $budgetYear = $budget_year != null ? $budget_year : '';
                        @endphp

                        @php
                            // Function to fetch data from proposed_annual_budget_salaries_items table
                            function fetchData($category, $institute_id, $budget_year)
                            {
                                return DB::select(
                                    "
                                SELECT 
                                    COUNT(*) AS total_emp,
                                    SUM(a.annual_gross_salary) AS annual_gross_salary,
                                    SUM(a.total_increment) AS increment_1
                                FROM proposed_annual_budget_salaries_items a
                                JOIN employees e ON a.emp_id = e.emp_id
                                WHERE a.pabs_id IN (
                                    SELECT id 
                                    FROM proposed_annual_budget_salaries 
                                    WHERE institute_code = ? AND budget_year = ?
                                )
                                AND e.category = ?
                                ",
                                    [$institute_id, $budget_year, $category],
                                );
                            }

                            // Function to fetch data from proposed_annual_budget_vacant_items table
                            function fetchDataVacant($nature_position, $institute_id, $budget_year)
                            {
                                return DB::select(
                                    "
                                    SELECT 
                                        SUM(no_of_position) AS total_emp,
                                        SUM(a.total_annua_budget) AS total_annua_budget
                                    FROM proposed_annual_budget_vacant_items a
                                    WHERE a.pabvp_id IN (
                                        SELECT id 
                                        FROM proposed_annual_budget_vacant 
                                        WHERE institute_code = ? AND budget_year = ?
                                    )
                                    AND a.nature_position = ?
                                    ",
                                    [$institute_id, $budget_year, $nature_position],
                                );
                            }

                            // Fetch data for Teaching - Existing
                            $pabs_listing_teaching = fetchData('Teaching', $r_institute_id, $bud->financial_year);

                            // Fetch data for Teaching - Vacant & Promotion Case
                            $pabs_listing_teaching_v = fetchDataVacant('Teaching', $r_institute_id, $bud->financial_year);

                            // Fetch data for Non Teaching - Existing
                            $pabs_listing_non_teaching = fetchData('Non Teaching', $r_institute_id, $bud->financial_year);

                            // Fetch data for Non Teaching - Vacant & Promotion Case
                            $pabs_listing_non_teaching_v = fetchDataVacant(
                                'Non Teaching',
                                $r_institute_id,
                                $bud->financial_year
                            );

                            // Fetch data from annual_budget_other_emp and annual_budget_other_emp_items tables
                            $paboe = DB::table('annual_budget_other_emp')
                                ->where('institute_code', $r_institute_id)
                                ->where('budget_year', $bud->financial_year)
                                ->first();

                            $items = [];
                            $a1 = 0;
                            $a2 = 0;
                            if ($paboe) {
                                $items = DB::table('annual_budget_other_emp_items as paboei')
                                    ->select('designation')
                                    ->selectRaw(
                                        'sum(no_of_new_intake) as item_count, SUM(budget_income) as total_income',
                                    )
                                    ->where('paboei.paboe_id', $paboe->id)
                                    ->groupBy('designation')
                                    ->get();

                                foreach ($items as $item) {
                                    $a1 += $item->item_count;
                                    $a2 += round($item->total_income / 1000);
                                }
                            }

                            // Calculate increment total
                            $increment_total =
                                round(
                                    $pabs_listing_teaching[0]->increment_1 * 12 +
                                        $pabs_listing_non_teaching[0]->increment_1 * 12,
                                ) / 1000;

                            // Calculate subtotal (C)
                            $subtotal_C = $a2 + $increment_total;

                            // Calculate total amounts
                            $total_amount_emp =
                                $a1 +
                                (isset($pabs_listing_teaching[0]->total_emp)
                                    ? $pabs_listing_teaching[0]->total_emp
                                    : 0) +
                                (isset($pabs_listing_non_teaching_v[0]->total_emp)
                                    ? $pabs_listing_non_teaching_v[0]->total_emp
                                    : 0) +
                                (isset($pabs_listing_non_teaching[0]->total_emp)
                                    ? $pabs_listing_non_teaching[0]->total_emp
                                    : 0) +
                                (isset($pabs_listing_teaching_v[0]->total_emp)
                                    ? $pabs_listing_teaching_v[0]->total_emp
                                    : 0);

                            $total_amount_budget =
                                $a2 +
                                (isset($pabs_listing_teaching[0]->annual_gross_salary)
                                    ? round($pabs_listing_teaching[0]->annual_gross_salary / 1000)
                                    : 0) +
                                (isset($pabs_listing_non_teaching_v[0]->total_annua_budget)
                                    ? round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)
                                    : 0) +
                                (isset($pabs_listing_non_teaching[0]->annual_gross_salary)
                                    ? round($pabs_listing_non_teaching[0]->annual_gross_salary / 1000)
                                    : 0) +
                                (isset($pabs_listing_teaching_v[0]->total_annua_budget)
                                    ? round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)
                                    : 0);
                        @endphp

                        <table class="table-container">
                            <thead>
                                <tr>
                                    <th style="text-align: left;font-weight:600;">Description</th>
                                    <th style="font-weight:600;">No. of Employees</th>
                                    <th style="font-weight:600;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align: left;">Total Teaching - Existing</td>
                                    <td>{{ isset($pabs_listing_teaching[0]->total_emp) ? $pabs_listing_teaching[0]->total_emp : '' }}
                                    </td>
                                    <td>{{ isset($pabs_listing_teaching[0]->annual_gross_salary) ? number_format(round($pabs_listing_teaching[0]->annual_gross_salary / 1000) - round(($pabs_listing_teaching[0]->increment_1 * 12) / 1000)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: left;">Total Teaching - Vacant & Promotion Case</td>
                                    <td>{{ isset($pabs_listing_teaching_v[0]->total_emp) ? $pabs_listing_teaching_v[0]->total_emp : '' }}
                                    </td>
                                    <td>{{ isset($pabs_listing_teaching_v[0]->total_annua_budget) ? number_format(round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight:600;">Sub Total (A)</td>
                                    <td style="font-weight:600;">
                                        {{ (isset($pabs_listing_teaching[0]->total_emp) ? $pabs_listing_teaching[0]->total_emp : 0) +
                                            (isset($pabs_listing_teaching_v[0]->total_emp) ? $pabs_listing_teaching_v[0]->total_emp : 0) }}
                                    </td>
                                    <td style="font-weight:600;">
                                        {{ number_format(
                                            (isset($pabs_listing_teaching[0]->annual_gross_salary)
                                                ? round($pabs_listing_teaching[0]->annual_gross_salary / 1000) -
                                                    round(($pabs_listing_teaching[0]->increment_1 * 12) / 1000)
                                                : 0) +
                                                (isset($pabs_listing_teaching_v[0]->total_annua_budget)
                                                    ? round($pabs_listing_teaching_v[0]->total_annua_budget / 1000)
                                                    : 0),
                                        ) }}
                                    </td>
                                </tr>
                                <tr style="background-color: slategray">
                                    <td colspan="3"> &nbsp;&nbsp;&nbsp;</td>
                                </tr>
                                <tr>
                                    <td style="text-align: left;">Total Non Teaching - Existing</td>
                                    <td>{{ isset($pabs_listing_non_teaching[0]->total_emp) ? $pabs_listing_non_teaching[0]->total_emp : '' }}
                                    </td>
                                    <td>{{ isset($pabs_listing_non_teaching[0]->annual_gross_salary) ? number_format(round(($pabs_listing_non_teaching[0]->annual_gross_salary - $pabs_listing_non_teaching[0]->increment_1 * 12) / 1000)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: left;">Total Non Teaching - Vacant & Promotion Case</td>
                                    <td>{{ isset($pabs_listing_non_teaching_v[0]->total_emp) ? $pabs_listing_non_teaching_v[0]->total_emp : '' }}
                                    </td>
                                    <td>{{ isset($pabs_listing_non_teaching_v[0]->total_annua_budget) ? number_format(round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight:600;">Sub Total (B)</td>
                                    <td style="font-weight:600;">
                                        {{ (isset($pabs_listing_non_teaching[0]->total_emp) ? $pabs_listing_non_teaching[0]->total_emp : 0) +
                                            (isset($pabs_listing_non_teaching_v[0]->total_emp) ? $pabs_listing_non_teaching_v[0]->total_emp : 0) }}
                                    </td>
                                    <td style="font-weight:600;">
                                        {{ number_format(
                                            (isset($pabs_listing_non_teaching[0]->annual_gross_salary)
                                                ? round($pabs_listing_non_teaching[0]->annual_gross_salary / 1000) -
                                                    round(($pabs_listing_non_teaching[0]->increment_1 * 12) / 1000)
                                                : 0) +
                                                (isset($pabs_listing_non_teaching_v[0]->total_annua_budget)
                                                    ? round($pabs_listing_non_teaching_v[0]->total_annua_budget / 1000)
                                                    : 0),
                                        ) }}
                                    </td>
                                </tr>
                                <tr style="background-color: slategray">
                                    <td colspan="3"> &nbsp;&nbsp;&nbsp;</td>
                                </tr>
                                @if (isset($items))
                                    @foreach ($items as $index => $item)
                                        <tr>
                                            <td style="text-align: left;">{{ $item->designation }}</td>
                                            <td>{{ $item->item_count }}</td>
                                            <td>{{ number_format(round($item->total_income / 1000)) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                                <tr>
                                    <td style="text-align: left;">Increment</td>
                                    <td></td>
                                    <td>{{ number_format(round($increment_total)) }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:600;">Sub Total (C)</td>
                                    <td style="font-weight:600;">{{ $a1 }}</td>
                                    <td style="font-weight:600;">{{ number_format($subtotal_C) }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:600;text-align: left">Total Amount</td>
                                    <td style="font-weight:600;">{{ $total_amount_emp }}</td>
                                    <td style="font-weight:600;">{{ number_format($total_amount_budget) }}</td>
                                </tr>
                            </tbody>
                        </table>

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
            '.other_expenses_projected,.other_expenses_actual ,.other_expenses_budget,.other_expenses_actual',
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
                var utitotal = actual ? (actual / budget * 100).toFixed(2) : 0;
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

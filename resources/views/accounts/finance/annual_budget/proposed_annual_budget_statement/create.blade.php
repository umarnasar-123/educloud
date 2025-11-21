@extends('layout.finance_main')
@section('title', 'Proposed Annual Budget Statement Showing')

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
            font-size: 9px !important;
        }

        .table-container td {
            border: 1px solid black;
            padding: 3px;
            font-size: 9px !important;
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

        table th {
            background: #333F4F;
            color: #ffff;
            font-weight: 700;
            border-left: 2px solid #fff !important;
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
                        <h4 class="text-center title font-weight-bold">@yield('title') </h4>
                    </div>

                    {{-- container --}}

                    <div class="">

                        <!-- Company Code Row -->
                        <form action="{{ route('proposedannualbudgetstatement-create') }}" method="GET">

                            <div class="row mb-2 align-items-center border py-2 rounded"
                                style="border-bottom: 10px solid #343A40 !important;">

                                <div class="col-md-6">
                                    <h6 class="mb-2 font-bold font-14 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40;">Company: </h6>
                                </div>

                                <div class="col-md-6">
                                    <h6 class="mb-2 font-bold font-14 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #343A40;font-color: #343A40;">Financial / Budget Year:
                                    </h6>
                                </div>

                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">Company</h6>
                                </div>

                                <div class="col-md-5">

                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp

                                    <select class="form-select form-control select2" id="comp_code" name="company_code">
                                        <option value=""> Select Company </option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                @if ($r_comp_code == $val->company_code) selected @endif>{{ $val->company_code }}
                                                ({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>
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
                                            <option value="" selected> Select Financial Year </option>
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
                            <button type="submit" name="submitbtn" value="1"
                                class="btn btn-clr btn-dark ms-3 me-3">Go</button>

                        </form>
                        <br>
                        <div class="row mb-3 d-none">
                            <div class="col-md-2 d-flex align-items-center">
                                <form action="{{ route('proposedannualbudgetstatement-pdf') }}" method="GET"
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

                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">View Report In
                                        PDF</button>
                                </form>
                            </div>
                        </div>
                        {{-- </form> --}}

                        <div class="row mb-3">
                            <div class="col-md-2 d-flex align-items-center">
                                <form action="{{ route('proposedannualbudgetstatement-pdf') }}" method="GET"
                                    target="_blank">
                                    <button type="submit" class="btn btn-clr btn-outline-dark ms-3 me-3">View Report In
                                        PDF</button>
                                </form>
                            </div>
                        </div>

                        @php
                            $budget_group_account_listing = DB::table('acc_institute')->get();
                            $budgetYear = $budget_year != null ? $budget_year : '';
                            $th_rowspan = count($budget_group_account_listing);
                        @endphp

                        <form action="{{ route('proposedannualbudgetstatement-store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="institute_code"
                                value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                            <input type="hidden" name="budget_year"
                                value="{{ $budget_year != null ? $budget_year : '' }}">
                            <input type="hidden" name="company_code_1"
                                value="{{ $r_comp_code != null ? $r_comp_code : '' }}">
                            <input type="hidden" name="from_date_1" value="{{ date('Y-m-d', strtotime($from_date)) }}">
                            <input type="hidden" name="to_date_1" value="{{ date('Y-m-d', strtotime($to_date)) }}">

                            @if ($show_edit == false)
                                @php
                                    $chunks = $institutes->chunk(10); // chunk into groups of 10
                                    // dd($chunks);
                                @endphp
                                <form method="POST" action="{{ route('proposedannualbudgetstatement-store') }}">
                                    @csrf
                                    <input type="hidden" name="budget_year" value="{{ $budget_year }}">


                                    @foreach ($chunks as $chunkIndex => $instituteChunk)
                                        <table class="table-container" style="margin-bottom: 30px;">
                                            <thead style="background-color: #333f4f; color: #ffffff">
                                                <tr>
                                                    <th>Sub GL Acc Title</th>
                                                    @foreach ($instituteChunk as $institute)
                                                        @php
                                                            // dd($institute->institute_code);
                                                        @endphp
                                                        <th>{{ $institute->institute_code }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($groupedResults as $subGlAccTitle => $items)
                                                    <tr>
                                                        <td style="text-align: left;width:350px;">{{ $subGlAccTitle }}
                                                        </td>
                                                        @foreach ($instituteChunk as $institute)
                                                            @php
                                                                $amount =
                                                                    $items->firstWhere(
                                                                        'institute_code',
                                                                        $institute->institute_code,
                                                                    )->total_budget_amount ?? 0;
                                                            @endphp
                                                            <td>
                                                                <input type="number"
                                                                    name="amounts[{{ $subGlAccTitle }}][{{ $institute->institute_code }}]"
                                                                    value="{{ $amount }}" class="form-control"
                                                                    step="0.01" style="width:100px;">
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                                <tr class="bg-info" style="background-color: #333f4f;">
                                                    <td style="color: white; font-weight: 800;">Total</td>
                                                    @foreach ($instituteChunk as $institute)
                                                        @php
                                                            $total = $results
                                                                ->where('institute_code', $institute->institute_code)
                                                                ->sum('total_budget_amount');
                                                        @endphp
                                                        <td class="total-cell"
                                                            data-institute="{{ $institute->institute_code }}"
                                                            style="color: white; font-weight: 700;">
                                                            {{ number_format($total) }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    @endforeach
                                    <button type="submit" class="btn btn-primary mb-5">Save Changes</button>
                                </form>
                            @else
                                @php
                                    $chunks = $institutes->chunk(10); // chunk into groups of 10
                                @endphp
                                <form method="POST" action="{{ route('proposedannualbudgetstatement-store') }}">
                                    @csrf
                                    <input type="hidden" name="budget_year" value="{{ $budget_year }}">
                                    @foreach ($chunks as $chunkIndex => $instituteChunk)
                                        <table class="table-container" style="margin-bottom: 30px;">
                                            <thead style="background-color: #333f4f; color: #ffffff">
                                                <tr>
                                                    <th>Sub GL Acc Title</th>
                                                    @foreach ($instituteChunk as $institute)
                                                        <th>{{ $institute->institute_code }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($groupedResults as $subGlAccTitle => $items)
                                                    <tr>
                                                        <td style="text-align: left;width:350px;">{{ $subGlAccTitle }}
                                                        </td>
                                                        @foreach ($instituteChunk as $institute)
                                                            @php
                                                                $amount =
                                                                    $items->firstWhere(
                                                                        'institute_code',
                                                                        $institute->institute_code,
                                                                    )->total_budget_amount ?? 0;
                                                            @endphp
                                                            <td>
                                                                <input type="number"
                                                                    name="amounts[{{ $subGlAccTitle }}][{{ $institute->institute_code }}]"
                                                                    value="{{ $amount }}" class="form-control"
                                                                    step="0.01" style="width:100px;">
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                                <tr class="bg-info" style="background-color: #333f4f;">
                                                    <td style="color: white; font-weight: 800;">Total</td>
                                                    @foreach ($instituteChunk as $institute)
                                                        @php
                                                            $total = $results
                                                                ->where('institute_code', $institute->institute_code)
                                                                ->sum('total_budget_amount');
                                                        @endphp
                                                        <td class="total-cell"
                                                            data-institute="{{ $institute->institute_code }}"
                                                            style="color: white; font-weight: 700;">
                                                            {{ number_format($total) }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    @endforeach

                                    <button type="submit" class="btn btn-primary mb-5">Save Changes</button>
                                </form>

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
        < script src = "https://code.jquery.com/jquery-3.6.0.min.js" >
    </script>
    <script>
        $(document).ready(function() {
            $('input[type="number"]').on('input', function() {
                // Get all unique institute codes from input name
                const allInstitutes = new Set();

                $('input[type="number"]').each(function() {
                    const name = $(this).attr('name');
                    const match = name.match(/\[(.*?)\]\[(.*?)\]/);
                    if (match && match[2]) {
                        allInstitutes.add(match[2]);
                    }
                });

                // Recalculate totals per institute
                allInstitutes.forEach(function(instCode) {
                    let total = 0;

                    // Select all inputs for this institute
                    $('input[name*="[' + instCode + ']"]').each(function() {
                        const val = parseFloat($(this).val()) || 0;
                        total += val;
                    });

                    // Update the corresponding total cell
                    $('td.total-cell[data-institute="' + instCode + '"]').text(total
                    .toLocaleString());
                });
            });
        });
    </script>

@endsection

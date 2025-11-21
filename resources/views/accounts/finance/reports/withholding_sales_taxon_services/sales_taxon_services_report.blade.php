@extends('layout.main')
@section('title', 'Sales Tax On Services Report')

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

        table.dataTable thead>tr>th.sorting_asc,
        table.dataTable thead>tr>th.sorting_desc,
        table.dataTable thead>tr>th.sorting,
        table.dataTable thead>tr>td.sorting_asc,
        table.dataTable thead>tr>td.sorting_desc,
        table.dataTable thead>tr>td.sorting {
            padding-right: 40px;
        }

        th.fw-normal {
            background-color: #16365c;
        }

        .btn-clr {
            background-color: #00C292;
            color: #fff;
            transition: 2s;

        }

        .btn-clr:hover {
            color: #00C292;
            background: #fff;
            border: 1px solid #333f4f;
            transition: 2s;
            -webkit-transition-duration: 0.4s;
            transition-duration: 0.4s;
            box-shadow: 0 0px 10px 0 #00C292, 0 5px 10px 0 #00C292;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0, 0, 0);
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
            /* background: #969ea6; */
            /* opacity: 0.8; */
        }

        .modal-content:hover span.close {
            transition: 2s;
            background: #fff;
            color: #000 !important;
        }

        .modal-content:hover {
            box-shadow: 0 5px 10px rgb(0 194 146);
            transition: 2s;
            background: #343a40;
            color: #fff !important;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50% !important;
        }

        .close {
            color: #aaa;
            background: #16365c;
            float: right;
            font-size: 28px;
            transition: 2s;
            font-weight: bold;
            width: 34px;
            height: 35px;
            margin-bottom: 5px;
            padding: 1px;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 5px 10px #fff;
            transition: 2s;
        }

        .table-container {
            /* overflow: auto; */
            height: 300px;
            /* Set a max height for vertical scrolling */
            position: relative;
        }

        #example23 {
            width: 100%;
            /* Ensure table takes full width */
            border-collapse: collapse;
        }

        #example23 th {
            position: sticky;
            top: 0;
            z-index: 2;
        }

        #example23 th,
        #example23 td {
            padding: 8px;
            text-align: left;
            white-space: nowrap;
            /* Prevent columns from wrapping text */
        }

        thead th {
            background-color: #16365c;
            color: white;
        }

        .scroll-table {
            overflow: scroll;
            height: 500px;
        }
    </style>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="font-size: 25px;" class="badge badge-success p4">Update Information</h2>

            <form id="paymentForm">
                @csrf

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

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="psid">Transaction ID:</label>
                        <input type="text" class="form-control" id="p3036_trans_ids" name="p3036_trans_ids" required><br>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="psid">PSID:</label>
                        <input type="text" class="form-control" id="psid" name="p3036_psid" required><br>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="cpr">CPR:</label>
                        <input type="text" class="form-control" id="p3036_cpr" name="p3036_cpr" required><br>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="bank">Bank:</label>
                        <input type="text" class="form-control" id="p3036_bank" name="p3036_bank" required><br>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="city">City:</label>
                        <input type="text" class="form-control" id="p3036_city" name="city" required><br>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="chequeNo">Cheque No:</label>
                        <input type="text" class="form-control" id="p3036_cheque_no" name="p3036_cheque_no" required><br>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="paymentDate">Payment Date:</label>
                        <input type="date" class="form-control" id="p3036_payment_date" name="p3036_payment_date"
                            required><br>
                    </div>
                </div>

                <button class="btn btn-clr mt-4" type="submit">Submit</button>

            </form>
        </div>
    </div>

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">
                        <a href="{{ route('acc-reports-withholding-sales-taxon-services-report') }}">
                            @yield('title')
                        </a>
                    </li>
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
                        <form action="{{ url('/acc/reports/sales/taxon-services/report') }}" method="GET">

                            <!-- Period Range Row -->
                            <div class="row mb-2 align-items-center border pt-0 py-2 rounded"
                                style="border-bottom: 10px solid #16365c !important;">
                                <div class="col-md-12">
                                    <h6 class="mb-2 border-bottom py-3 px-2 mt-0 text-white rounded-top"
                                        style="background-color: #16365c;">Period Range</h6>
                                </div>
                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Date Form</h6>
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
                                    <button type="submit" class="btn btn-clr" name="submitbtn"
                                        value="submit">Go</button>
                                </div>
                            </div>

                        </form>

                        <div class="d-flex justify-content-between row mb-2 align-items-center">
                            <div class="col-md-7">
                                <button id="openModal" class="btn btn-clr">Update Details</button>
                            </div>
                            <div class="col-md-1">
                                <button type="button" id="export_button" class="btn btn-success btn-clr">Export
                                    Excel</button>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 d-flex align-items-center">
                                {{-- <p class="mb-0 fw-bold mr-3">PDF</p> --}}
                                {{-- <form action="{{ url('/acc/reports/gl-report/pdf') }}" method="GET" target="_blank">
                                            <input type="hidden" name="pdf_report_r_gl_acc_code" value="{{ $r_gl_acc_code != null ? $r_gl_acc_code : '' }}">
                                            <input type="hidden" name="pdf_report_r_sub_gl_acc_code" value="{{ $r_sub_gl_acc_code != null ? $r_sub_gl_acc_code : '' }}">
                                            <input type="hidden" name="pdf_report_project_id" value="{{ $r_project_id != null ? $r_project_id : '' }}">
                                            <input type="hidden" name="pdf_report_faculty_id" value="{{ $r_faculty_id != null ? $r_faculty_id : '' }}">
                                            <input type="hidden" name="pdf_report_institute_id" value="{{ $r_institute_id != null ? $r_institute_id : '' }}">
                                            <input type="hidden" name="pdf_report_department_id" value="{{ $r_department_id != null ? $r_department_id : '' }}">
                                            <input type="hidden" name="pdf_report_from_date"
                                                value="{{ $from_date != null ? date('d-M-y', strtotime($from_date)) : date('d-M-y') }}">
                                            <input type="hidden" name="pdf_report_to_date"
                                                value="{{ $to_date != null ? date('d-M-y', strtotime($to_date)) : date('d-M-y') }}">
                                            <button type="submit" class="btn btn-outline-dark ms-3 me-3">View In PDF</button>
                                        </form> --}}
                            </div>

                            {{-- <div class="col-md-8 d-flex align-items-center">
                                        <p class="mb-0 fw-bold mr-3">Show Opening</p>
                                        <select>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div> --}}
                        </div>

                        <div class="scroll-table">
                            <table style="height:300px;" class="table table-striped display" id="employee_data"
                                border="1">
                                <thead
                                    style="color: white;background-color: #16365c; position: sticky !important; top: 0px;"
                                    class="bg-blue text-white fw-normal">
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Serial</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Student ID</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Student CNIC</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Student Name</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Transaction ID</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Transaction Date</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Fee Type</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Traiff Code</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Traiff Name</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Total Taxable</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Previous Taxable</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Current Taxable</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Tax Rate</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Tax u/r 42L</th>

                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Student Address</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Student Email</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Student Phone No.</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Parents / Guardian CNIC</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Parents / Guardian Name</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Parents / Guardian Address
                                    </th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Parents / Guardian Email</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Parents / Guardian Phone No.
                                    </th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Program</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Faculty</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">Campus</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">PSID No</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">CPR No.</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">CPR Bank</th>
                                    {{-- <th class="header_sticky text-nowrap fw-normal fw-normal">CPR Mode</th> --}}
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">CPR Cheque No.</th>
                                    <th class="header_sticky text-nowrap fw-normal fw-normal">CPR Date</th>

                                </thead>
                                <tbody>

                                    @forelse ($data_list as $key => $item)
                                        @php
                                            // Fetch party info
                                            $get_std_info = DB::table('students_enrollment_report')
                                                ->where('student_id', $item->student_id)
                                                ->first();

                                            $transaction = DB::table('acc_transactions')
                                                ->select('transaction_date', 'transaction_id')
                                                ->where('transaction_id', $item->ums_transaction_id)
                                                ->first();
                                        @endphp

                                        <tr>
                                            <td class="text-nowrap fw-normal fw-normal">{{ ++$key ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->student_id ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->student_nic ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->student_name ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">{{ $item->transaction_id ?? '' }}
                                            </td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ isset($item->transaction_date) ? date('d-M-Y', strtotime($item->transaction_date)) : '' }}
                                            </td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $item->ledger_type ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ 'Traiff Code' ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ 'Traiff Name' ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                @php
                                                    $tax_amount_get = DB::table('transactions_detail')
                                                        ->where('transaction_id', $item->transaction_id)
                                                        ->where('detail_account_id', '!=', 3111)
                                                        ->sum('cr');

                                                    $tax_cr_amount_get = DB::table('transactions_detail')
                                                        ->where('transaction_id', $item->transaction_id)
                                                        ->where('detail_account_id', 3111)
                                                        ->sum('cr');

                                                @endphp
                                                {{ isset($tax_cr_amount_get) ? round(($tax_cr_amount_get / 3) * 100) : '' }}

                                            </td>

                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ isset($tax_cr_amount_get) ? round(($tax_cr_amount_get / 3) * 100 - $tax_amount_get) : '' }}


                                            </td>
                                            <td class="text-nowrap fw-normal fw-normal">

                                                {{ $tax_amount_get ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                3%</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $tax_cr_amount_get !== null ? round($tax_cr_amount_get) : '' }}</td>



                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->current_address ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->student_email ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->student_cell_no ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->guardian_nic ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->guardian_name ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ 'Address' ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->guardian_email ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $get_std_info->guardian_cell_no ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">{{ $get_std_info->program ?? '' }}
                                            </td>
                                            <td class="text-nowrap fw-normal fw-normal">{{ $get_std_info->faculty ?? '' }}
                                            </td>
                                            <td class="text-nowrap fw-normal fw-normal">{{ $get_std_info->project ?? '' }}
                                            </td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $item->saletax_psid ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $item->saletax_cpr ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $item->saletax_bank ?? '' }}</td>
                                            {{-- <td class="text-nowrap fw-normal fw-normal">
                                                {{ $item->saletax_city ?? '' }}</td> --}}
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ $item->saletax_cheque_no ?? '' }}</td>
                                            <td class="text-nowrap fw-normal fw-normal">
                                                {{ isset($item->saletax_payment_date) ? date('d-M-Y', strtotime($item->saletax_payment_date)) : '' }}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="21">No Data Found</td>
                                        </tr>
                                    @endforelse

                                </tbody>

                                {{-- <tfoot>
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
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                    <th></th> <!-- Placeholder for Balance -->
                                </tr>
                            </tfoot> --}}
                            </table>

                        </div>
                    </div>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery UI -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="http://localhost:8080/public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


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
    <!-- jQuery -->

    <!-- TableExport Plugin -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/TableExport/5.2.0/css/tableexport.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/TableExport/5.2.0/js/tableexport.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>



    <script>
        $(document).ready(function() {

            // $('#example23').DataTable({
            //     responsive: false,
            //     scrollY: 'calc(75vh - 200px)',
            //     scrollX: true,
            //     fixedHeader: true,
            //     dom: 'lBfrtip',
            //     lengthMenu: [
            //         [10, 25, 50, -1],
            //         [10, 25, 50, 'All']
            //     ],
            //     buttons: [{
            //         extend: 'excel',
            //         text: 'Download In Excel',
            //         exportOptions: {
            //             columns: ':visible:not(.no-export)'
            //         }
            //     }],
            //     order: [
            //         [1, 'asc']
            //     ]
            // });

            // $('#example23').DataTable({
            //     responsive: true,
            //     dom: 'lBfrtip',
            //     buttons: [
            //         'copy', 'csv', 'excel', 'pdf', 'print'
            //     ]
            // });

            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
            //     'btn btn-primary mr-1');

            function html_table_to_excel(type) {
    var data = document.getElementById('employee_data');
    var file = XLSX.utils.table_to_book(data, { sheet: "sheet1" });

    // Write and download file directly
    XLSX.writeFile(file, 'sales_taxon_services_report.' + type);
}

document.getElementById('export_button').addEventListener('click', () => {
    html_table_to_excel('xlsx');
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

            $('#paymentForm').submit(function(e) {
                e.preventDefault();

                var formData = $(this).serialize();

                $.ajax({
                    url: '/acc/reports/sales/taxon-services/submit',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        alert("Data Updated Successfully!");
                        $('#myModal').hide(); // Hide the modal on success
                    },
                    error: function(xhr, status, error) {
                        alert("There was an error: " + error);
                    }
                });
            });

            // Close modal when 'x' is clicked
            $('.close').click(function() {
                $('#myModal').hide();
            });

            // Open the modal
            $("#openModal").click(function() {
                $("#myModal").css("display", "block");
            });

            // Close the modal when the user clicks on <span> (x)
            $(".close").click(function() {
                $("#myModal").css("display", "none");
            });

            // Close the modal when the user clicks anywhere outside of the modal
            $(window).click(function(event) {
                if ($(event.target).is("#myModal")) {
                    $("#myModal").css("display", "none");
                }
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

@endsection

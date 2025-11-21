@extends('layout.finance_main')
@section('title', 'Create Bank Account Statement')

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

        .form-head {
            background: #333f4f;
            color: #fff;
            padding: 10px;
            border-radius: 10px;
        }

        .form-head h4 {
            font-weight: 500;
            line-height: 1;
        }

        .form-box {
            border: 3px solid #333F4F;
            padding: 15px;
            border-radius: 10px;
            /* box-shadow: 10px 10px 5px #333F4F; */
        }

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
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

        .table thead tr th {
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
        }
    </style>

    <div class="row row mt-lg-n5">

        <div class="col-md-12">

            <div class="card">
                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">

                            <div>
                                <div class="form-head mb-2 text-center">
                                    <div class="white-box p-1">
                                        <h4>Finance Management System</h4>
                                        <h4>Hamdard University</h4>
                                        <h4>Bank Account Statement</h4>
                                    </div>
                                </div>
                            </div>

                            <div class="manual-form pr-2 pl-2"
                                style="border: 2px solid #333F4F !important; border-radius:10px;">

                                <form action="{{ route('bankStatement.report') }}" method="GET">

                                    <!-- Period Range Row -->

                                    <div class="row mb-2 align-items-center pt-0 rounded"
                                        style="border-bottom: 3px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Date From</h6>
                                        </div>

                                        <div class="col-md-4">

                                            <div class="input-group mb-1 mt-1">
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

                                            <div class="input-group mb-1 mt-1">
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

                                    <!-- Company Code Row -->

                                    <div class="row mb-2 align-items-center rounded"
                                        style="border-bottom: 3px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Company Code</h6>
                                        </div>

                                        <div class="col-md-4">
                                            @php
                                                $company_list = DB::select('select * from acc_companies');
                                            @endphp

                                            <select class="form-select form-control select2" id="comp_code"
                                                name="comp_code">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($company_list as $key => $val)
                                                    <option value="{{ $val->company_code }}"
                                                        @if ($r_comp_code == $val->company_code) selected @endif>
                                                        {{ $val->company_code }}
                                                        ({{ $val->company_name }})
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Bank Branch Code</h6>
                                        </div>

                                        <div class="col-md-4">

                                            @php
                                                $bank_branches = DB::select("select * from acc_banks_branches where assign_company='" . $r_comp_code . "'");
                                            @endphp

                                            <select class="form-select form-control select2 assign_bank_branch"
                                                id="comp_code" name="assign_bank_branch">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($bank_branches as $key => $val)
                                                    <option value="{{ $val->bank_branch_code }}"
                                                        @if ($r_assign_bank_branch == $val->bank_branch_code) selected @endif>
                                                        {{ $val->bank_branch_code }}
                                                        ({{ $val->bank_branch_title }})
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>

                                    <div class="row mb-2 align-items-center rounded"
                                        style="border-bottom: 3px solid #333F4F !important;">

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Bank Account</h6>
                                        </div>

                                        <div class="col-md-4">

                                            @php
                                                $banks = DB::select('select * from acc_banks_accounts');
                                            @endphp

                                            <select class="form-select form-control select2 assign_bank_account"
                                                id="comp_code" name="assign_bank">
                                                <option value="">--- Choose ---</option>
                                                @foreach ($banks as $key => $val)
                                                    <option value="{{ $val->bank_id }}"
                                                        @if ($r_assign_bank == $val->bank_id) selected @endif>
                                                        {{ $val->bank_id }}
                                                        ({{ $val->bank_title }})
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <div class="col-md-2">
                                            <h6 class="mb-0 font-weight-bold">Assign Sub GL Account</h6>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" class="form-control" readonly name=""
                                                id="bank_gl_title">
                                            <input type="hidden" name="assign_sub_gl" id="assign_sub_gl">
                                        </div>

                                    </div>

                                    <div class="row mb-2 align-items-center">
                                        <div class="col-sm-2">
                                            <button style="font-size: 12px;" type="submit" class="btn btn-dark btn-lg"
                                                name="submitbtn" value="submit">Run Report</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            @if (session()->has('success'))
                                <div class="alert alert-success">
                                    {{ session()->get('success') }}

                                </div>
                            @endif

                            @if (session()->has('errors'))
                                <div class="alert alert-danger">
                                    {{ session()->get('errors') }}
                                </div>
                            @endif

                            <div class="row mb-2 mt-4 align-items-center border rounded"
                                style="border-bottom: 3px solid #333F4F !important;">

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold">Download Sample File</h6>
                                </div>

                                <div class="col-md-2 mt-1">
                                    <a href="{{ url('public/bank_statement/Bank Statement.xlsx') }}"
                                        class="bg-dark btn btn-success mt-2 mb-2 mr-2" download>Download</a>
                                </div>

                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">Upload File</h6>
                                </div>

                                <form style="display: flex; align-items: center;" class="col-lg-7"
                                    action="{{ route('bankStatement.file') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-md-5 mt-4">
                                        <div class="form-group" id="">
                                            <div class="input-group mb-3">
                                                <input type="file" id="file" name="file" class="form-control"
                                                    accept=".xlsx, .xls" required>
                                            </div>
                                            @if ($errors->first('file'))
                                                <div class="text-danger">
                                                    {{ $errors->first('file') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <button id="" type="submit"
                                            class="bg-dark btn btn-success mr-2">Upload</button>
                                    </div>
                                </form>
                            </div>

                            {{-- <form action="{{ route('bankStatement.file') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-2 align-items-center border rounded"
                            style="border-bottom: 5px solid #333F4F !important;">

                            <div class="col-md-2">
                                <h6 class="mb-0 font-weight-bold">Upload File</h6>
                            </div>

                            <div class="col-md-4 mt-4">
                                <div class="form-group" id="">
                                    <div class="input-group mb-3">
                                        <input type="file" id="file" name="file" class="form-control"
                                            accept=".xlsx, .xls" required>
                                    </div>
                                    @if ($errors->first('file'))
                                        <div class="text-danger">
                                            {{ $errors->first('file') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Upload</button>
                        </div>
                    </form> --}}

                            <div class="tab-content mt-4" id="nav-tabContent">

                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel"
                                    aria-labelledby="nav-home-tab">
                                    <div class="row mb-3">
                                        <div class="col-md-4 d-flex align-items-center">
                                        </div>
                                    </div>

                                    <table class="table table-striped" id="example23">

                                        <thead class="bg-dark text-white fw-normal">

                                            <th class="fw-normal">Transaction Date</th>

                                            <th class="fw-normal">Value Date</th>

                                            <th class="fw-normal">Document No.</th>

                                            <th class="fw-normal">PV No.</th>

                                            <th class="fw-normal">Post Instrument No.</th>

                                            <th class="fw-normal">Instrument No.</th>

                                            <th class="fw-normal">Debit</th>

                                            <th class="fw-normal">Credit</th>

                                            <th class="fw-normal">Balance</th>

                                            <th class="fw-normal">Descriptions</th>

                                        </thead>

                                        <tbody>

                                            @forelse ($bank_statement_data_list as $item)
                                                <tr>
                                                    <td>{{ date('d-M-y', strtotime($item->transaction_date)) }}</td>

                                                    <td>{{ $item->value_date }}</td>

                                                    <td>{{ $item->document_no }}</td>

                                                    <td>{{ $item->pv_no }}</td>

                                                    <td>{{ $item->post_instrument_no }}</td>

                                                    <td>{{ $item->instrument_no }}</td>

                                                    <td>{{ number_format($item->dr, 2) }}</td>

                                                    <td>{{ number_format($item->cr, 2) }}</td>

                                                    <td>{{ number_format($item->balance) }}</td>

                                                    <td>{{ $item->descriptions }}</td>
                                                </tr>

                                            @empty
                                                <tr>
                                                    <td colspan="10">No data found</td>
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

                                                <th></th> <!-- Placeholder for Instrument No -->

                                                <th style="font-size: 12px; font-weight: 700;" class="totalDebit">0</th>
                                                <!-- Placeholder for Debit Total -->

                                                <th style="font-size: 12px; font-weight: 700;" class="totalCredit">0</th>
                                                <!-- Placeholder for Credit Total -->

                                                <th></th> <!-- Placeholder for Instrument No -->

                                                <th></th> <!-- Placeholder for Balance -->
                                            </tr>

                                        </tfoot>

                                    </table>
                                </div>

                                <div class="tab-pane fade" id="nav-profile" role="tabpanel"
                                    aria-labelledby="nav-profile-tab">

                                    <div class="row mb-3">
                                        <div class="col-md-4 d-flex align-items-center">
                                            <p class="mb-0 fw-bold">PDF</p>
                                            <a href="#" class="btn btn-outline-dark ms-3 me-3">View In PDF</a>
                                            <a href="#" class="btn btn-outline-dark">View In PDF</a>
                                        </div>
                                    </div>

                                    <table class="table table-striped" id="example2311">

                                        <thead class="bg-blue text-white fw-normal">

                                            <th class="fw-normal">Date</th>

                                            <th class="fw-normal">Voucher Type</th>

                                            <th class="fw-normal">Transaction ID</th>

                                            <th class="fw-normal">Project</th>

                                            <th class="fw-normal">Faculty</th>

                                            <th class="fw-normal">Institute</th>

                                            <th class="fw-normal">Department</th>

                                            <th class="fw-normal">Description Opening Balance</th>

                                            <th class="fw-normal">Instrument No</th>

                                            <th class="fw-normal">Debit</th>

                                            <th class="fw-normal">Credit</th>

                                            <th class="fw-normal">Balance</th>

                                        </thead>

                                        <tbody>

                                            {{-- @forelse ($gl_report_data_list as $item)

                                                <tr>

                                                 <td>{{ date('d-M-y',strtotime($item->transaction_date)) }}</td>

                                                 <td>{{ $item->voucher_type }}</td>

                                                 <td>{{ $item->transaction_id }}</td>

                                                 <td>{{ $item->project }}</td>

                                                 <td>{{ $item->faculty }}</td>

                                                 <td>{{ $item->faculty }}</td>

                                                 <td>{{ $item->detail_narration }}</td>

                                                 <td>{{ $item->detail_narration }}</td>

                                                 <td>{{ number_format($item->dr) }}</td>

                                                 <td>{{ number_format($item->cr) }}</td>

                                                 <td>{{ number_format($item->balance) }}</td>

                                             </tr>

                                                @empty
                                                  <tr>
                                                     <td colspan="7">No data found</td>
                                                 </tr>
                                                @endforelse --}}
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th>Total</th>

                                                <th></th> <!-- Placeholder for Voucher Type -->

                                                <th></th> <!-- Placeholder for Transaction ID -->

                                                <th></th> <!-- Placeholder for Description Opening Balance -->

                                                <th></th> <!-- Placeholder for Instrument No -->

                                                <th style="font-size: 10px" class="totalDebit2">0</th>
                                                <!-- Placeholder for Debit Total -->

                                                <th style="font-size: 10px" class="totalCredit2">0</th>
                                                <!-- Placeholder for Credit Total -->

                                                <th></th> <!-- Placeholder for Balance -->
                                            </tr>
                                        </tfoot>
                                    </table>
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


            <script>
                $(document).ready(function() {

                    $(".assign_bank_account").change(function(e) {

                        e.preventDefault();
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var assign_company = $('#comp_code').val();
                        var assign_bank_account = $('.assign_bank_account').val();
                        var assign_bank_branch = $('.assign_bank_branch').val();

                        $.ajax({
                            url: "{{ url('/acc/banks/bank-statement/get-bankglbyid') }}",
                            method: "POST",
                            data: {
                                'assign_company': assign_company,
                                'assign_bank_account': assign_bank_account,
                                'assign_bank_branch': assign_bank_branch,
                            },

                            success: function(data) {
                                $('#assign_sub_gl').val(data.response.bank_sub_gl);
                                $('#bank_gl_title').val(data.response.bank_gl_title);
                                if (data.response.duplicate_error == 1) {
                                    $('#duplicate_error').show();
                                    $('#submitBtn').attr('disabled', true);
                                } else {
                                    $('#duplicate_error').hide();
                                    $('#submitBtn').attr('disabled', false);
                                }
                            }
                        });
                    })

                    // GET BANK ACCOUNT BY Bank Branch
                    $(".assign_bank_branch").change(function(e) {

                        e.preventDefault();
                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        var assign_bank_branch = $('.assign_bank_branch').val();

                        $.ajax({
                            url: "{{ url('/acc/banks/bank-statement/get-bankaccountbyid') }}",
                            method: "POST",
                            data: {
                                'assign_bank_branch': assign_bank_branch,
                            },

                            success: function(data) {
                                $('.assign_bank_account').html(data.response.bank_account_dropdown);

                            }
                        });
                    })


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
                                $(".assign_bank_branch").html(data.bank_branch_dropdown);
                                // $(".assign_bank_account").html(data.bank_account_dropdown);
                                $("#vendor_profile_code").html(data.vendor_profile_dropdown);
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
                        }],

                        columnDefs: [{
                                type: 'date',
                                targets: 0
                            } // Assuming "Date" is the first column (index 0)
                        ],

                        order: [
                            [0, 'asc']
                        ]
                    });

                    // Calculate and update Debit and Credit totals

                    function updateFooterTotals() {

                        var totalDebit = 0;
                        var totalCredit = 0;
                        table.rows({
                            search: 'applied'
                        }).data().each(function(row) {

                            // Assuming Debit and Credit are formatted strings, e.g., "1,234.56"

                            var debitValue = parseFloat(row[6].replace(/,/g, '')) || 0; // Parse and remove commas

                            var creditValue = parseFloat(row[7].replace(/,/g, '')) || 0; // Parse and remove commas

                            totalDebit += debitValue;

                            totalCredit += creditValue;

                        });

                        // Format the totals for display

                        var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                        var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                        // Update the footer elements

                        // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);

                        // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);

                        // $('.totalDebit').text(totalDebit.toFixed(2));

                        // $('.totalCredit').text(totalCredit.toFixed(2));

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

                        buttons: [

                            {
                                extend: 'excel',
                                text: 'Download In Excel',
                                exportOptions: {
                                    columns: ':visible:not(.no-export)'
                                }
                            }
                        ],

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

                            var debitValue = parseFloat(row[6].replace(/,/g, '')) || 0; // Parse and remove commas

                            var creditValue = parseFloat(row[7].replace(/,/g, '')) || 0; // Parse and remove commas

                            totalDebit += debitValue;

                            totalCredit += creditValue;
                        });

                        // Format the totals for display

                        var formattedTotalDebit = totalDebit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                        var formattedTotalCredit = totalCredit.toFixed().replace(/\B(?=(\d{3})+(?!\d))/g, ',');

                        // Update the footer elements

                        // $('#example23 tfoot th:nth-child(6)').text(formattedTotalDebit);

                        // $('#example23 tfoot th:nth-child(7)').text(formattedTotalCredit);

                        // $('.totalDebit').text(totalDebit.toFixed(2));

                        // $('.totalCredit').text(totalCredit.toFixed(2));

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

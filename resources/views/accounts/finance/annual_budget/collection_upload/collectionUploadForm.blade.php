@extends('layout.finance_main')
@section('title', 'Collection Upload')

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
                                        <h4>@yield('title')</h4>
                                    </div>
                                </div>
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

                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">File Type</h6>
                                </div>

                                <form style="display: flex; align-items: center;" class="col-lg-7"
                                    action="{{ route('budgetperformance.upload') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="col-md-4">
                                        <select name="file_type" class="form-control">
                                            <option>Collection</option>
                                            <option>Fixed Assets Institute Wise</option>
                                            <option>Budget Performance-2023-24 & Budget Projection 2024-25 Capital Expenditure</option>
                                            <option>Other Income</option>
                                            <option>Other Fee Income</option>
                                            <option>Other 1</option>
                                            <option>Other 2</option>
                                            <option>Other 3</option>
                                        </select>
                                    </div>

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

                                @php
                                    $files = DB::table('ACC_FINANCE_BUDGET_EXCEL')->get();
                                @endphp
                                <ul>
                                    @foreach ($files as $file)
                                        <li style="padding-top:10px;">
                                            <strong>File Type:</strong> {{ $file->file_type }}
                                            <a class="btn btn-primary"
                                                href="{{ url('/public/collection_report') }}/{{ $file->file_path }}"
                                                download>Download</a>
                                        </li>
                                    @endforeach
                                </ul>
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

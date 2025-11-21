@extends('layout.finance_main')
@section('title', 'Advance Adjustment')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        div#ui-datepicker-div {
            width: 350px;
        }

        .loader {
            display: none;
            position: fixed;
            /* or 'absolute' depending on your layout needs */
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-top: 16px solid #3498db;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            z-index: 9999;
            /* Adjust this value based on your needs */
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-sm-2 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        .col-md-8 {
            margin-left: -9px;
            padding-left: 0px;
            padding-bottom: 4.3px;
        }

        .col-md-11 {
            max-width: 91%;
        }

        .row-with-shadow {
            box-shadow: 6px 12px 6px rgba(0, 0, 0, 0.1);
        }

        .checkbox-th {
            display: flex;
            align-items: center;
        }

        .checkbox-th .line {
            flex-grow: 1;
            border-bottom: 1px solid #ccc;
            margin: 0 10px;
        }

        .checkbox-th input[type="checkbox"] {
            margin-right: 5px;
        }

        .form-input {
            width: 85%;
        }

        .form-control:disabled,
        .form-control[readonly] {
            opacity: 1 !important;
            padding-bottom: 6px !important;
            text-align: left;
        }

        .select2 {
            text-align: left;
        }

        .button {
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: 0.375rem 0.75rem;
            font-size: .875rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
            color: #fff;
            background-color: #03a9f3;
            border-color: #03a9f3;
        }

        th {
            background-color: #333f4f !important;
        }

        .th {
            font-weight: 600 !important;
        }

        .td {
            font-weight: 600 !important;
        }

        .checkbox-wrapper {
            --borderColor: #16365c;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .checkbox-wrapper input[type=checkbox] {
            -webkit-appearance: none;
            appearance: none;
            vertical-align: middle;
            background: transparent;
            font-size: 1.8em;
            border-radius: 0.125em;
            display: inline-block;
            border: var(--borderWidth) solid var(--borderColor);
            width: 0.75em;
            aspect-ratio: 1;
            position: relative;
        }

        .checkbox-wrapper input[type=checkbox]:before,
        .checkbox-wrapper input[type=checkbox]:after {
            content: "";
            position: absolute;
            background: var(--borderColor);
            width: calc(var(--borderWidth) * 3);
            height: var(--borderWidth);
            top: 50%;
            left: 10%;
            transform-origin: left center;
        }

        .checkbox-wrapper input[type=checkbox]:before {
            transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(0);
            transition: transform 200ms ease-in 200ms;
        }

        .checkbox-wrapper input[type=checkbox]:after {
            width: calc(var(--borderWidth) * 5);
            transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(0);
            transform-origin: left center;
            transition: transform 200ms ease-in;
        }

        .checkbox-wrapper input[type=checkbox]:checked:before {
            transform: rotate(45deg) translate(calc(var(--borderWidth) / -2), calc(var(--borderWidth) / -2)) scaleX(1);
            transition: transform 200ms ease-in;
        }

        .checkbox-wrapper input[type=checkbox]:checked:after {
            width: calc(var(--borderWidth) * 5);
            transform: rotate(-45deg) translateY(calc(var(--borderWidth) * 2)) scaleX(1);
            transition: transform 200ms ease-out 200ms;
        }

        .checkbox-wrapper input[type=checkbox]:focus {
            outline: calc(var(--borderWidth) / 2) dotted rgba(0, 0, 0, 0.25);
        }

        .quantity {
            display: inline-flex;
            border: 2px solid #3498db;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #333f4f;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #2980b9;
        }

        .input-box {
            width: 45px;
            text-align: left;
            border: none;
            padding: 8px 10px;
            font-size: 16px;
            outline: none;
            height: 30px;
            padding: 0px;
        }

        /* Hide the number input spin buttons */
        .input-box::-webkit-inner-spin-button,
        .input-box::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .input-box[type="number"] {
            -moz-appearance: textfield;
            text-align: center !important;
        }

        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 5px 5px;
            font-size: 10px;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .expened-text:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        input#input20 {
            width: 100px !important;
        }

        input#result0 {
            width: 100px !important;
        }

        .formbold-btn {
            text-align: left;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #6a64f1;
            color: white;
            cursor: pointer;
            width: 45%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .table thead tr th {
            font-size: 10px;
        }

        tbody tr td {
            font-size: 10px;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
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
            background-color: rgba(0, 0, 0, 0.8);
        }

        .modal-content {
            margin: 5% auto;
            width: 80%;
            max-width: 900px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 0px;
            right: 5px;
            color: #0b0909;
            font-size: 25px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Image styles */
        #fileViewer img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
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

        .white-box {
            border: 2px solid #fff;
            border-radius: 10px;
        }

        table thead tr th {
            background: #333f4f;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody tr td {
            border: 2px solid #333F4F !important;
        }
    </style>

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
        </div>
    </div>
    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Acounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}

            <form id="journal_voucher">
                @csrf
                <div class="nav nav-tabs" id="nav-tab" role="tablist"
                    style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                    {{-- <button class="nav-item nav-link active button" id="nav-home-tab" data-toggle="tab" href="#nav-home"
                            role="tab" aria-controls="nav-home" aria-selected="true">Create New</button> --}}
                    {{-- <button class="nav-item nav-link button" id="nav-veiw-tab" data-toggle="tab" href="#nav-veiw"
                            role="tab" aria-controls="nav-veiw" aria-selected="true">Save as Draft</button> --}}
                    <button type="button" id="create_form"class="btn btn-primary">Create New</button>
                    <button id="save" type="submit" class="btn btn-primary">Save</button>
                    <button type="button" id="print" onclick="print_pdf()" class="btn btn-primary"
                        disabled>Print</button>
                    <button type="button" id="view" class="btn btn-primary">Listing</button>
                </div>

                <div class="form">


                    <div id="fileModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('fileModal')">&times;</span>
                            <div id="fileViewer"></div>
                        </div>
                    </div>

                    <div class="loader"></div>
                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>
                    <input type="hidden" name="pab_no">

                    <div class="row">
                        <div class="col-md-10">
                            <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="border-inline: 9px solid #16365c !important; } ">
                                <div class="row justify-content-center align-items-center g-2">

                                    @php
                                     
                                        $value = DB::table('transactions')
                                        ->select(DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'))
                                        ->value('UMS_TRANSACTION_ID');
                                       
                                        $ums_transaction_id = $value + 1;

                                    @endphp

                                    <div class="col-md-2">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold">JV No.:</label>

                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control custom-placeholder"
                                                    placeholder="JV No" name="jv_no" readonly id="jv_no"
                                                    value="{{ $ums_transaction_id }}"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold">RAPV No.:</label>

                                            <div class="input-group mb-0 form-input">
                                                <select name="rapv_code" id="check_rapv_code"
                                                    class="form-control form_wrapper submitted select2">
                                                    <option value="" selected>Select</option>
                                                    @foreach ($rapv as $item)
                                                        <option value="{{ $item->rapv_no }}">
                                                            {{ $item->rapv_no }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="button" id="insert"
                                                    class="btn btn-primary ml-2">Insert</button>
                                            </div>
                                        </div>
                                    </div>

                                   
                                    <div class="col-md-4">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold">Posting Date :</label>

                                            <div class="input-group mb-0 form-input">
                                                <input type="date" name="posting_date" id="posting_date"
                                                    placeholder="Date" class="form-control submitted"
                                                    value="<?php echo date('Y-m-d'); ?>" style="height: 32px !important;">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Company Code Row -->
                            <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                                style="border-block: 9px solid #16365c !important;">

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company</h6>
                                </div>

                                <div class="col-md-3">
                                    <select name="assign_company" id="check_assign_company"
                                        class="form-control form_wrapper submitted select2">
                                        <option value="" disabled selected>Select</option>

                                    </select>
                                </div>

                                <div class="col-md-7">
                                    <input type="text" style="text-align: left;" placeholder="Company Title"
                                        id="company_title" class="form-control submitted" disabled>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Title of Vendor</h6>
                                </div>

                                <div class="col-sm-3">
                                    <select name="assign_vendor_id" id="assign_vendor_id"
                                        class="form-control form_wrapper select2 submitted">
                                        <option value="" selected>Select</option>

                                    </select>
                                </div>

                                <div class="col-md-7">
                                    <input type="text" style="text-align: left;"
                                        placeholder="Expense Account" id="vendor_title"
                                        class="form-control submitted" readonly disabled>
                                </div>

                                
                                
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Description</h6>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" style="text-align: left;"
                                        placeholder="Description" id="description"
                                        class="form-control submitted" name="description">
                                </div>
                            </div>
                        </div>

                      
                    </div>

                    <div class="table-responsive m-t-40">
                        <table id="myDataTable"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="width:100%">
                            <thead style="color:white;background: #16365c;">
                                <tr>
                                    <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                    <th>RAPV No.</th>
                                    <th>Sub GL Code</th>
                                    <th>Title of Sub GL Account</th>
                                    <th>Project</th>
                                    <th>Institue / Operating Unit</th>
                                    <th>Department / Cost Center</th>
                                    {{-- <th>WHT</th>
                                    <th>WHT Amount DR</th>
                                    <th>WHT Amount CR</th> --}}
                                    <th>Debit Amount</th>
                                    <th>Credit Amount</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th>Total Ammount</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    {{-- <th></th>
                                    <th></th>
                                    <th></th> --}}
                                    <th></th>
                                    <th></th>
                                    <th id="debit_total"></th>
                                    <th id="credit_total"></th>
                                    {{-- <th></th> --}}
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                            </svg>Delete
                        </button> --}}

                    </div>

            </form>
        </div>

        <div class="card show_table" style="display: none">

            <div class="card-body">
                <h4 class="card-title"></h4>
                <h6 class="card-subtitle"></h6>
                <div class="table-responsive  scrollitm-t-40">
                    <table id="example23"
                        class="display nowrap text-center table table-hover table-striped table-bordered" cellspacing="0"
                        width="100%">

                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>JV No.</th>
                                <th>Total Debit Amount</th>
                                {{-- <th>Company</th>
                                    <th>Project</th>
                                    <th>Institute</th>
                                    <th>Item</th>
                                    <th>Total</th> --}}
                            </tr>
                        </thead>

                        <tbody>

                            @php
                                $count = 1;
                                $total_amount = 0;
                            @endphp

                    

                        </tbody>

                       

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    <script></script>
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

    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script type="text/javascript">
        $("#view").click(function() {
            if ($('#view').html() == 'Form') {
                // $('.form-width').remove('col-lg-10')
                // $('.form-width').addClass('col-lg-12')
                $('.show_table').hide()
                $('.form').show()
                $('#view').text('Listing')

            } else {
                $('.form').hide()
                $('.show_table').show()
                $('#view').text('Form')
            }
        })

        $(document).ready(function() {
            // responsive table

            $('#example23').DataTable({
                responsive: true,
                // dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print'
                // ]
            });
            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
            //     'btn btn-primary mr-1');
        });

        //Submit Form
        //-----------------------------------------------------------------------
        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#journal_voucher")[0]);
            var url = "{{ route('JournalVoucher-store') }}";

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false,
                contentType: false,

                beforeSend: function() {
                    $('.loader').show();
                },

                complete: function() {
                    $('.loader').hide();
                },

                success: function(data) {
                    if (!data.status) {
                        if (Array.isArray(data.message)) {
                            var string = data.message.join('\n');

                        } else {
                            var string = data.message
                        }
                        swal.fire('error',
                            string, "error");
                    }
                    if (data.status) {

                        swal.fire('Operation Successful',
                            data.message, "success");
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                    }
                }
            });

            return false;
        });

        //-----------------------------------------------------------------------
        function print_pdf() {

            var jv_no = $('#jv_no').val();
            alert(jv_no);

            var url = '/acc/pettycash/journalvoucher/pdf/' + jv_no;

            console.log(url)
            $.ajax({
                type: "GET",
                url: url,
                xhrFields: {
                    responseType: 'blob' // Set response type to blob
                },
                beforeSend: function() {
                    $('.loader').show();
                },
                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.
                success: function(data) {

                    swal.fire('Journal Voucher Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });

                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'jv.pdf';
                    // Append the link to the document body and trigger the click event to initiate download
                    document.body.appendChild(link);
                    link.click();
                    // Remove the link from the document body
                    document.body.removeChild(link);

                    console.log(data)
                }
            })
        }

        $('#create_form').click(function() {
            window.location.href = "{{ route('JournalVoucher-create') }}";
        });


        var selectedFileAdvice = []
        var selectedFileRegister = []

        $('.hide-input').hide()
        $('.loader').hide();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function viewBill(rowIndex, file) {
            const modal = document.getElementById('fileModal');
            const fileViewer = document.getElementById('fileViewer');

            const fileName = file[rowIndex];
            // alert(fileName)
            const baseUrl = "{{ asset('/public/petty_cash/voucher') }}";
            const fileUrl = `${baseUrl}/${fileName}`;
            // alert(fileUrl)
            if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                // Open image in modal
                fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;

                modal.style.display = 'block';
            } else if (fileName.endsWith('.pdf')) {
                // Open image in modal

                window.open(fileUrl, '_blank');

            }
            //     // Handle other file types or show an error message
            //     console.error("Unsupported file type");
            // }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);

            // Close modal
            modal.style.display = 'none';
        }

        function getAll(file) {
            if (file.length !== 0) {
                const modal = document.getElementById('fileModal');
                const fileViewer = document.getElementById('fileViewer');
                $.ajax({
                    type: 'POST',
                    url: '/acc/pettycash/mergepdf',
                    data: {
                        files: file
                    },
                    success: function(data) {
                        if (data?.status == false) {
                            fileViewer.innerHTML = `unexpected Exception `;

                            modal.style.display = 'block';
                        }
                        if (data?.status == true) {

                            const baseUrl = "{{ asset('/public/petty_cash/voucher') }}" || 0;
                            const fileUrl = `${baseUrl}/${data.path}` || '1.dd';

                            window.open(fileUrl, '_blank');
                        }
                    }
                })
            }
        }
    </script>
    <script>
        $(document).ready(function() {
            var companies = [];
            var projects = [];
            var institutes = [];
            var department = [];
            var petty_cash_accounts = [];
            var items = [];
            var Advice_items = [];
            var Register_items = [];
            rowIndex = 0;
            advicerowIndex = 0;
            registerrowIndex = 0;
            var total = 0

            function isEmpty(value) {
                return (value == null || (typeof value === "string" && value.trim().length === 0));
            }
            $('#advice').click(function() {
                var advice_total = 0;

                console.log(Advice_items, 'advice')
                $('#advice_datatables tbody').empty()
                if (Advice_items) {
                    $.each(Advice_items, function(index, item) {

                        var newRow = '<tr>';
                        // Step 1: Checkbox
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.rapv_id}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.pcv_no}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.project}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.institute}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.department_name}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.title_of_item}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.measurement_of_unit}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.quantity}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.per_qty_budget}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.total_budget_amount}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.remarks}  </td>`;
                        newRow += ` <td align="center">
                                    <a href="#" class="button" onclick="viewBill(${index},selectedFileAdvice)">View Bill</a>
                                </td>`;
                        newRow += `</tr>`;
                        advice_total = advice_total + parseInt(item.total_budget_amount)
                        $('#advice_datatables tbody').append(newRow);
                        $('#advice_total').html(advice_total)
                    })
                    const modal = document.getElementById('Advice_modal');
                    modal.style.display = 'block';

                }
            })
            $('#register').click(function() {
                var register_total = 0

                console.log(selectedFileRegister, 'Register')
                $('#register_datatables tbody').empty()
                if (Register_items) {
                    $.each(Register_items, function(index, item) {

                        var newRow = '<tr>';
                        // Step 1: Checkbox
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.pcv_id}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.department_name}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.project}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.institute}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.title_of_item}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.measurement_of_unit}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.quantity}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.per_qty_budget}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.total_budget_amount}  </td>`;
                        newRow +=
                            ` <td style="text-align:center;padding: 18px;">${item.remarks}  </td>`;
                        newRow += ` <td align="center">
                                    <a href="#" class="button" onclick="viewBill(${index},selectedFileRegister)">View Bill</a>
                                </td>`;
                        newRow += `</tr>`;
                        register_total = register_total + parseInt(item.total_budget_amount)
                        $('#register_datatables tbody').append(newRow);
                        $('#register_total').html(register_total)
                    })
                    const modal = document.getElementById('Register_modal');
                    modal.style.display = 'block';

                }
            })
            $('#insert').click(function() {
                let rapv = $('#check_rapv_code').val()
                let company = $('#check_assign_company').val()
                let check_expense_account = $('#check_expense_account').val()
                let assign_vendor_id = $('#assign_vendor_id').val()
                // let emp_code = $('#check_assign_code').val()

                if (!isEmpty(rapv)) {
                    $.ajax({
                        type: 'POST',
                        url: '/advance/adjustment/getData',
                        data: {
                            rapv: rapv,
                            company: company,
                            check_expense_account: check_expense_account,
                            assign_vendor_id: assign_vendor_id
                            // emp_code: emp_code
                        },
                        beforeSend: function() {
                            $('.loader').show();
                        },
                        complete: function() {
                            $('.loader').hide();
                        },
                        success: function(data) {
                            var sub_total = 0
                            $('#check_assign_payment_mode').prop('disabled', false);
                            console.log(data)
                            if (data.status) {
                                companies = data.companies;
                                projects = data.projects;
                                institutes = data.institutes;
                                departments = data.department;
                                petty_cash_accounts = data.petty_cash_acc;
                                items = data.items;

                                if (data.is_first == 1) {

                                    //companies
                                    $.each(data.companies, function(index, companies) {
                                        $('#check_assign_company').append(
                                            '<option value="' + companies
                                            .company_code + '" ' + (data.data[0]
                                                .company_code == companies
                                                .company_code ? 'selected' : '') +
                                            '>' +
                                            companies.company_code +
                                            '</option>');
                                        if (data.data[0].company_code == companies
                                            .company_code) {

                                            var filtered = data.companies.filter(
                                                function(company) {
                                                    return company.company_code ===
                                                        data.data[0].company_code;
                                                });

                                            $('#company_title').val(filtered[0]
                                                .company_name)
                                        }

                                    });
                                    $('#check_assign_petty_cash_account').empty()
                                    //petty cash account
                                    $.each(data.petty_cash_acc, function(index, pet) {

                                        $('#check_assign_petty_cash_account').append(
                                            '<option value="' + pet
                                            .sub_gl_acc_code + '" ' + (data.data[0]
                                                .petty_cash_account_code == pet
                                                .sub_gl_acc_code ? 'selected' : ''
                                            ) +
                                            '>' +
                                            pet.sub_gl_acc +
                                            '</option>');
                                        if (data.data[0].petty_cash_account_code == pet
                                            .sub_gl_acc_code) {
                                            console.log(petty_cash_accounts, 'petty')
                                            var filtered = petty_cash_accounts.filter(
                                                function(pet) {
                                                    return pet.sub_gl_acc_code ===
                                                        data.data[0]
                                                        .petty_cash_account_code;
                                                });

                                            $('#petty_cash_account_title').val(filtered[
                                                    0]
                                                .sub_gl_acc)
                                        }

                                    });

                                    //Payment Mode
                                    console.log(data.data[0].payment_mode, 'check');
                                    $('#check_assign_payment_mode').append(
                                        '<option value="" >select</option>'
                                    );
                                    $('#check_assign_payment_mode').append(
                                        '<option value="online" ' + (data.data[0]
                                            .payment_mode == 'online' ? 'selected' : '') +
                                        '>online</option>'
                                    );
                                    $('#check_assign_payment_mode').append(
                                        '<option value="cheque" ' + (data.data[0]
                                            .payment_mode == 'cheque' ? 'selected' : '') +
                                        '>cheque</option>'
                                    );

                                    if (data.data[0].payment_mode == 'online') {
                                        $('.hide-input').show();
                                        $('.hide-input1').show();

                                        $(`#bank_title`).val(data.data[0].bank_title ? data
                                            .data[0]
                                            .bank_title :
                                            'not found')
                                        $(`#branch_code`).val(data.data[0].branch_code ? data
                                            .data[0]
                                            .branch_code : 'not found')
                                        $(`#account_no`).val(data.data[0].account_no ? data
                                            .data[0]
                                            .account_no :
                                            'not found')
                                        $.each(data.user, function(index, user) {
                                            $('#check_assign_code').append(
                                                '<option value="' + user.emp_id +
                                                '" ' + (data.data[0]
                                                    .emp_id == user.emp_id ?
                                                    'selected' : '') +
                                                '>' + user.emp_id + '</option>'
                                            );
                                            if (data.data[0].emp_id == user.emp_id) {
                                                $('#code_title').val(user.emp_name)
                                            }
                                        })
                                    }
                                    if (data.data[0].payment_mode == 'cheque') {
                                        $('.hide-input1').show();

                                        $.each(data.user, function(index, user) {
                                            $('#check_assign_code').append(
                                                '<option value="' + user.emp_id +
                                                '" ' + (data.data[0]
                                                    .emp_id == user.emp_id ?
                                                    'selected' : '') +
                                                '>' + user.emp_id + '</option>'
                                            );
                                            if (data.data[0].emp_id == user.emp_id) {
                                                $('#code_title').val(user.emp_name)
                                            }
                                        })
                                    }

                                    // update list
                                    $('#check_rapv_code').empty()
                                    $('#check_rapv_code').append(
                                        '<option value="" disable>select</option>');
                                    $.each(data.list, function(index, item) {

                                        $('#check_rapv_code').append(
                                            '<option value="' + item.rapv_no +
                                            '" >' +
                                            item.rapv_no +
                                            '</option>');

                                    });

                                }
                                // end of first time data

                                console.log(department)
                                //Reimbursement Advice list
                                $.each(data.data[0].advice_items, function(index, item) {
                                    Advice_items[advicerowIndex] = item
                                    Advice_items[advicerowIndex].project = data.data[0]
                                        .project_code
                                    Advice_items[advicerowIndex].institute = data.data[
                                        0].institute_code
                                    selectedFileAdvice[advicerowIndex] = item.bill
                                    advicerowIndex++;
                                    //  $('#advice_institute').val(data.data[0].institute_code)
                                    // $('#advice_project').val(data.data[0].project_code)
                                    $('#advice_company').val(data.data[0].company_code)
                                    // $('#advice_institute_title').val(data.data[0].institute_name)
                                    // $('#advice_project_title').val(data.data[0].project_name)
                                    $('#advice_company_title').val(data.data[0]
                                        .company_name)

                                })

                                $.each(data.data[0].register_items, function(index, item) {
                                    Register_items[registerrowIndex] = item
                                    Register_items[registerrowIndex]['project'] = data
                                        .data[0].project_code
                                    Register_items[registerrowIndex]['institute'] = data
                                        .data[0].institute_code
                                    selectedFileRegister[registerrowIndex] = item.bill
                                    registerrowIndex++;
                                    // $('#register_institute').val(data.data[0].institute_code)
                                    // $('#register_project').val(data.data[0].project_code)
                                    $('#register_company').val(data.data[0]
                                        .company_code)
                                    // $('#register_institute_title').val(data.data[0].institute_name)
                                    // $('#register_project_title').val(data.data[0].project_name)
                                    $('#register_company_title').val(data.data[0]
                                        .company_name)
                                })

                                $.each(data.data[0].items, function(index, item) {

                                    var newRow = '<tr>';
                                    // Step 1: Checkbox
                                    newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;

                                    newRow += `<td align="center">
<input type="text" name="items[${rowIndex}][rapv]" readonly class="expened-text" value="${data.data[0].rapv_no}">
</td>`

                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][sub_gl_acc_code]" readonly class="expened-text" value="${item.sub_gl_acc_code}">
</td>`
                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][sub_gl_acc]" readonly class="expened-text" value="${item.sub_gl_acc}">
</td>`

                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][project_code]" readonly class="expened-text" value="${data.data[0].project_code}">
</td>`
                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][institute_code]" readonly class="expened-text" value="${data.data[0].institute_code}">
</td>`

                                    newRow += `
                                                        <td align="center">
                                                            <select class="form-select custom-select select2 dept_listing"
                                                                style="text-align:center;" name="items[${rowIndex}][department_id]">
                                                                <option value="">Select</option>`
                                    var company = $('#check_assign_company').val()
                                    var filtereddepartment = departments.filter(
                                        function(department) {
                                            return department
                                                .institute_code === data.data[0]
                                                .institute_code;
                                        });
                                    console.log(filtereddepartment, 'filter')
                                    $.each(filtereddepartment, function(index,
                                        department) {
                                        console.log(department
                                            .department_code ===
                                            item.department_code,
                                            'depart');

                                        newRow +=
                                            `<option value="${department.department_code}" ${department.department_code === item.department_code ? 'selected' : ''}>${department.department_name}</option>`;
                                    });
                                    newRow += ` </select>
                                                        </td>`;

                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][wht]" readonly class="expened-text" value="">
</td>`
                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][wht_amount_dr]" readonly class="expened-text" value="">
</td>`
                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][wht_amount_cr]" readonly class="expened-text" value="">
</td>`
                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][debit_amount]" readonly class="expened-text" value="${item.debit_amount}">
</td>`
                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][credit_amount]" readonly class="expened-text" value="">
</td>`

                                    newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][description]" readonly class="expened-text" value="${data.data[0].description}">
</td>`
                                    $('#myDataTable tbody').append(newRow);
                                    // $(`#title${rowIndex}`).css('display', 'none')
                                    // $(`#branch${rowIndex}`).css('display', 'none')
                                    // $(`#account${rowIndex}`).css('display', 'none')
                                    total = total + parseInt(item
                                        .debit_amount)
                                    sub_total = sub_total + parseInt(item
                                        .debit_amount)
                                    $('.select2').select2();
                                    $('#debit_total').html(total)
                                    // $('#total_amount').val(total)

                                    // $('#total').html(total)
                                    // $('#myDatatable td:nth-child(1)').hide();

                                    rowIndex++;
                                })

                                var newRow = '<tr>';
                                // Step 1: Checkbox
                                newRow += `
                    <td style="text-align:center;padding: 18px;">
                        <input type="checkbox" class="deleteRowbyCheckbox">
                    </td>`;

                                newRow += `<td align="center">
<input type="text" name="items[${rowIndex}][rapv]" readonly class="expened-text" value="${data.data[0].rapv_no}">
</td>`

                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][sub_gl_acc_code]" readonly class="expened-text" value="${data.data[0].petty_cash_account_code}">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][sub_gl_acc]" readonly class="expened-text" value="${data.data[0].petty_cash_account_name}">
</td>`

                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][project_code]" readonly class="expened-text" value="${data.data[0].project_code}">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][institute_code]" readonly class="expened-text" value="${data.data[0].institute_code}">
</td>`

                                newRow += `
                                                        <td align="center">
                                                            <input type="text"  readonly class="expened-text" value="Dean ${data.data[0].faculty_code}">
                                                        </td>`;
                                newRow += `

                                                            <input type="hidden" name="items[${rowIndex}][department_id]" readonly class="expened-text" value="${data.data[0].dean_office_id}">
                                                        `;

                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][wht]" readonly class="expened-text" value="">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][wht_amount_dr]" readonly class="expened-text" value="">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][wht_amount_cr]" readonly class="expened-text" value="">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][debit_amount]" readonly class="expened-text" value="">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][credit_amount]" readonly class="expened-text" value="${sub_total}">
</td>`
                                newRow += ` <td   align="center">
<input type="text" name="items[${rowIndex}][description]" readonly class="expened-text" value="${data.data[0].description}">
</td>`
                                $('#myDataTable tbody').append(newRow);
                                $('.select2').select2();
                                $('#credit_total').html(total)
                                rowIndex++;

                                var selectElement = $('#check_rapv_code');

                                // Iterate through each option
                                if (data.is_first == 0) {
                                    selectElement.find('option').each(function() {
                                        // Check if the option's value is 'hu'
                                        console.log(selectElement)

                                        console.log(rapv, 'inside')
                                        if ($(this).val() === rapv) {
                                            // Remove the option from the select
                                            $(this).remove();
                                        }
                                    });
                                }

                            }
                        }
                    })
                }
            })
        })
    </script>
@endsection

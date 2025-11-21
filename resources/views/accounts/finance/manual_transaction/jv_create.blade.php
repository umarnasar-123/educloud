@extends('layout.finance_main')
@section('title', 'MANUAL JV/BPV')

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

        #loader {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-100%, -100%);
            z-index: 1000;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 5px;
        }

        .spinner-border {
            width: 6rem;
            height: 6rem;
            border: .75em solid currentColor;
            color: #03a9f3 !important;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 1.70s linear infinite;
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

        .th {}

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .table thead tr th {
            font-size: small !important;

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

        .select2-container {
            width: 100% !important;
        }

        .form-control {
            height: 32px !important;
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
                        <h4>Accounting Management System</h4>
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
                    <a target="_blank" href="{{ route('transaction') }}" type="button" id="tranaction"
                        class="btn btn-primary">Listing</a>
                </div>

                <div class="form">

                    {{-- <div id="Advice_modal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('Advice_modal')">&times;</span>
                            <div id="fileViewer">
                                <h5 style="text-align: center">PETTY CASH REIMBURSEMENT ADVICE</h5>
                                <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                    style="border-inline: 9px solid #16365c !important;  ">
                                    <div class="row justify-content-center align-items-center g-2">

                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company
                                            </h6>
                                        </div>

                                        <div class="col-sm-2">
                                            <input type="text" style="text-align: left;" placeholder="Company Title"
                                                id="advice_company" class="form-control" readonly>
                                        </div>

                                        <div class="col-md-8">
                                            <input type="text" style="text-align: left;" placeholder="Company Title"
                                                id="advice_company_title" class="form-control" readonly disabled>
                                        </div>

                                       
                                    </div>
                                </div>
                                <table id="advice_datatables"
                                    class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                    style="width:100%">
                                    <thead style="color:white;background: #16365c;">
                                        <tr>
                                            <th>PCRA No.</th>
                                            <th>PCV No.</th>
                                            <th>Project</th>
                                            <th>Institute</th>
                                            <th>Department / Cost Center</th>
                                            <th>Title of items</th>
                                            <th>Measurement of Unit</th>
                                            <th>Quantity</th>
                                            <th>Per QTY Price</th>
                                            <th>Total Amount</th>
                                            <th>Remarks</th>
                                            <th><a href="#Advice_modal" class="button"
                                                    onclick="getAll(selectedFileAdvice)">All</a></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                    <tfoot style=" color: white; background: #16365c;">
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th>Total Ammount</th>
                                            <th id="advice_total"></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div id="Register_modal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal('Register_modal')">&times;</span>
                            <div id="fileViewer">
                                <h5 style="text-align: center">PETTY CASH REGISTER</h5>
                                <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                    style="border-inline: 9px solid #16365c !important;  ">
                                    <div class="row justify-content-center align-items-center g-2">

                                        <div class="col-sm-2">
                                            <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company
                                            </h6>
                                        </div>

                                        <div class="col-sm-3">
                                            <input type="text" style="text-align: left;" placeholder="Company Title"
                                                id="register_company" class="form-control" readonly>
                                        </div>

                                        <div class="col-md-7">
                                            <input type="text" style="text-align: left;" placeholder="Company Title"
                                                id="register_company_title" class="form-control" readonly disabled>
                                        </div>

                            
                                    </div>
                                </div>

                                <table id="register_datatables"
                                    class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                    style="width:100%">
                                    <thead style="color: white;background: #16365c;">
                                        <tr>
                                            <th>PCV No.</th>
                                            <th>Project</th>
                                            <th>Institute</th>
                                            <th>Department / Cost Center</th>
                                            <th>Title of items</th>
                                            <th>Measurement of Unit</th>
                                            <th>Quantity</th>
                                            <th>Per QTY Price</th>
                                            <th>Total Amount</th>
                                            <th>Remarks</th>
                                            <th><a href="#Register_modal" class="button"
                                                    onclick="getAll(selectedFileRegister)">All</a></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                    <tfoot style=" color: white; background: #16365c;">
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th>Total Ammount</th>
                                            <th id="register_total"></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>
                        </div>
                    </div> --}}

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
                        <div class="col-md-12">
                            <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="border-inline: 9px solid #16365c !important; } ">
                                <div class="row justify-content-center align-items-center g-2">

                                    @php
                                        // $ums_transaction_id = DB::table('transactions')
                                        //     ->where('ums_transaction_id', 'like', '%JV%')
                                        //     ->max('ums_transaction_id');

                                        // $split = explode('-', $ums_transaction_id);

                                        // $id = $ums_transaction_id != null ? $split[1] + 1 : 1;
                                        // $ums_transaction_id = 'JV-' . $id;

                                        /////////////////////////////////

                                        // $ums_transaction_id = DB::table('transactions')
                                        //     ->where('ums_transaction_id', 'like', '%JV-%')
                                        //     ->max('ums_transaction_id');

                                        $value = DB::table('transactions')
                                            ->select(
                                                DB::raw('MAX(TO_NUMBER(UMS_TRANSACTION_ID)) as UMS_TRANSACTION_ID'),
                                            )
                                            ->value('UMS_TRANSACTION_ID');

                                        $ums_transaction_id = $value + 1;

                                    @endphp

                                    <div class="col-md-2">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold">Transaction No:</label>

                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control custom-placeholder"
                                                    placeholder="Auto Generated No" readonly id="trans_no"
                                                    style="border: 2px solid #c1c1c1; height: 32px !important;">
                                                <input type="hidden" id="jv_no" name="jv_no" value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Type:</label>
                                            <select name="t_type" class="form-select custom-select select2" id="type">
                                                <option value="">Select</option>
                                                <option value="BPV">BPV</option>
                                                <option value="JV">JV</option>
                                                <option value="VI">VI</option>
                                                <option value="BR">BR</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Link:</label>
                                            <select name="link" class="form-select custom-select select2" id="link">
                                                <option value="">Select</option>
                                                <option value="single" selected>single</option>
                                                <option value="multiple">multiple</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">REF Type:</label>
                                            <select name="ref_type" class="form-select custom-select select2"
                                                id="ref_type">
                                                <option value="">---- Select ----</option>
                                                <option value="rapv">RAPV</option>
                                                <option value="fa">FA</option>
                                                <option value="voucher">JV/VI</option>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">REF no:</label>
                                            <input type="texxt" name="ref_no" id="ref_no" placeholder="ref no"
                                                class="form-control submitted" value=""
                                                style="height: 32px !important;">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">

                                            <label class="mb-0 font-weight-bold">Value Date:</label>

                                            <div class="input-group mb-0 form-input">
                                                <input type="date" name="value_date" id="value_date"
                                                    placeholder="Date" class="form-control submitted"
                                                    value="<?php echo date('Y-m-d'); ?>" style="height: 32px !important;">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="calendar-icon"><i
                                                            class="fas fa-calendar"></i></span>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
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
                                    <select name="assign_company" id="comp_code" onchange="appendSubGlOptions(this);"
                                        class="form-control form_wrapper submitted select2">
                                        <option value="" disabled selected>--------- Select ---------</option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                data-company-name="{{ $val->company_name }}">
                                                {{ $val->company_code }} -({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-7">
                                    <input type="text" style="text-align: left;" placeholder="Company Title"
                                        id="company_title" class="form-control submitted" disabled>
                                </div>


                                <div class="col-sm-2 d-none" id="employee_dropdown">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>Employee
                                        ID</h6>
                                </div>
                                <div class="col-sm-3 d-none" id="employee_dropdown2">
                                    <select name="emp_id" id="emp_code"
                                        class="form-control form_wrapper select2 submitted" readonly>
                                        <option value="" selected>--------- Select ---------</option>
                                    </select>
                                </div>
                                <div class="col-sm-7 d-none" id="employee_dropdown3">
                                    <input type="text" style="text-align: left;" placeholder="Employee Name by ID"
                                        id="emp_title" class="form-control submitted" readonly disabled>
                                </div>

                                <div class="col-sm-2 d-none" id="vendor_dropdown">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>Title Of
                                        Vendor</h6>
                                </div>
                                <div class="col-sm-3 d-none" id="vendor_dropdown2">
                                    <select name="vendor_id" id="titleOfVendor"
                                        class="form-control form_wrapper select2 submitted" readonly>
                                        <option value="" selected>--------- Select ---------</option>
                                    </select>
                                </div>
                                <div class="col-sm-7 d-none" id="vendor_dropdown3">
                                    <input type="text" style="text-align: left;" placeholder="Vendor Company Name"
                                        id="vendor_title" class="form-control submitted" readonly disabled>
                                </div>
                                <div class="col-sm-2 ">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>Pay to
                                    </h6>
                                </div>
                                <div class="col-sm-8 ">
                                    <input style="border:1px solid black" type="text" style="text-align: left;"
                                        placeholder="Pay to" name="pay_to" id="pay_to"
                                        class="form-control submitted">
                                </div>
                                <div class="col-sm-2 ">

                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Payment Mode</h6>
                                </div>

                                <div class="col-sm-3">
                                    <select name="assign_payment_mode" id="check_assign_payment_mode"
                                        class="form-control form_wrapper select2 submitted">
                                        <option value="" selected>--------- Select ---------</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="online">Online</option>
                                    </select>
                                </div>
                                <div class="col-sm-7">
                                    <div>
                                        <button type="button" class="btn btn-primary togglebutton"
                                            id="toggleButton">Show Employee Dropdown</button>
                                    </div>
                                </div>

                                <div class="col-sm-2" id="" style="text-align: right;">
                                    <h6 class="mb-0 font-weight-bold">FBR document</h6>
                                </div>

                                <div class="col-sm-3" id="">

                                    <input type="file" name="fbr_docs" id="" accept=".pdf">

                                </div>
                                <div class="col-sm-7" id="">

                                </div>
                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Additional
                                        Documents</h6>
                                </div>

                                <div class="col-sm-6">
                                    <input type="file" name="all_documents[]" multiple id="documentsInput"
                                        accept=".pdf">
                                    <div id="previewArea"></div>
                                </div>

                            </div>
                        </div>


                    </div>

                    <div class="table-responsive m-t-40">
                        <div align="right">
                            <button id="add_new_row" type="button" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add Row
                            </button>

                            <button type="button" id="deleteSelected" class="btn btn-dribbble submitted"><svg
                                    xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                    height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                </svg>Delete
                            </button>
                        </div>
                        <table id="example5"
                            class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                            style="width:100%">
                            <thead style="color:white;background: #16365c;">
                                <tr>
                                    <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                    <th class="multi-jv" style="display: none">JV / INV NO</th>
                                    <th class="studentId" style="display: none">Student ID.</th>
                                    <th>Sub GL Code</th>
                                    <th>Institue / Operating Unit</th>
                                    <th>Department / Cost Center</th>
                                    <th>WHT</th>
                                    {{-- <th>WHT Amount DR</th>
                                    <th>WHT Amount CR</th> --}}
                                    <th>Debit Amount</th>
                                    <th>Credit Amount</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Delivery date</th>
                                    <th>Invoice No</th>
                                    <th>Invoice date</th>

                                    <th>Description</th>

                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot style=" color: white; background: #16365c;">
                                <tr>
                                    <th>Total Amount</th>
                                    <th class="multi-jv" style="display: none"></th>
                                    <th class="studentId" style="display: none"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th {{-- id="totalInput1" --}}></th>
                                    {{-- <th id="totalInput2"></th>
                                    <th id="totalInput3"></th> --}}
                                    <th id="totalInput4"></th>
                                    <th id="totalInput5"></th>
                                    {{-- <th></th> --}}
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>

                                </tr>
                            </tfoot>
                        </table>

                        <div class="d-none">
                            <input type="text" id="totalInput11" name="total_wtr">
                            <input type="text" id="totalInput22" name="total_wtr_dr">
                            <input type="text" id="totalInput33" name="total_wtr_cr">
                            <input type="text" id="totalInput44" name="total_dr">
                            <input type="text" id="totalInput55" name="total_cr">
                        </div>

                    </div>

            </form>
        </div>

        <div class="card show_table" style="display: none">


        </div>
    </div>
    </div>

    <div id="loader" style="display:none;">
        <div class="spinner-border" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <script>
        let selectedFiles = [];

        document.getElementById('documentsInput').addEventListener('change', function(e) {
            const previewArea = document.getElementById('previewArea');
            previewArea.innerHTML = ''; // Clear previous previews

            selectedFiles = Array.from(e.target.files); // Store selected files

            selectedFiles.forEach((file, index) => {
                const fileReader = new FileReader();

                fileReader.onload = function(e) {
                    const fileType = file.type;

                    const filePreviewWrapper = document.createElement('div');
                    filePreviewWrapper.style.position = 'relative';
                    filePreviewWrapper.style.display = 'inline-block';
                    filePreviewWrapper.style.margin = '10px';
                    filePreviewWrapper.style.cursor = 'pointer'; // Make the div clickable

                    // Create a cross (×) button to remove the file
                    const removeButton = document.createElement('span');
                    removeButton.textContent = '×';
                    removeButton.style.position = 'absolute';
                    removeButton.style.top = '0';
                    removeButton.style.right = '0';
                    removeButton.style.cursor = 'pointer';
                    removeButton.style.background = 'red';
                    removeButton.style.color = 'white';
                    removeButton.style.padding = '2px 5px';
                    removeButton.style.borderRadius = '50%';

                    removeButton.onclick = function(event) {
                        event.stopPropagation(); // Prevent opening file when clicking the cross
                        removeFile(index); // Call function to remove file
                    };

                    filePreviewWrapper.appendChild(removeButton);

                    // Preview for images
                    if (fileType.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.width = 100; // Set width for preview
                        filePreviewWrapper.appendChild(img);
                    }
                    // Preview for PDFs
                    else if (fileType === 'application/pdf') {
                        const iframe = document.createElement('iframe');
                        iframe.src = e.target.result;
                        iframe.width = '100%';
                        iframe.height = '200px'; // Set height for preview
                        filePreviewWrapper.appendChild(iframe);

                        // Open PDF in a new tab when clicking the div
                        filePreviewWrapper.onclick = function() {
                            const pdfWindow = window.open();
                            pdfWindow.location = e.target.result; // Open the PDF in a new tab
                        };
                    }
                    // For other files, just display the file name
                    else {
                        const p = document.createElement('p');
                        p.textContent = file.name;
                        filePreviewWrapper.appendChild(p);
                    }

                    previewArea.appendChild(filePreviewWrapper);
                };

                fileReader.readAsDataURL(file);
            });
        });

        // Function to remove file from selected list and preview
        function removeFile(index) {
            selectedFiles.splice(index, 1); // Remove the file from selected files

            // Update file input with the remaining files
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            document.getElementById('documentsInput').files = dataTransfer.files;

            // Rebuild the preview area
            const event = new Event('change');
            document.getElementById('documentsInput').dispatchEvent(event);
        }
    </script>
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

        let showEmployeeDropdown = true;

        document.getElementById("toggleButton").addEventListener("click", function() {
            if (showEmployeeDropdown) {
                $('#employee_dropdown, #employee_dropdown2, #employee_dropdown3').removeClass('d-none').fadeIn();
                $('#vendor_dropdown, #vendor_dropdown2, #vendor_dropdown3').fadeOut(function() {
                    $(this).addClass('d-none');
                });

                $('#titleOfVendor').val(null).trigger('change');
                $('#vendor_title').val('');

                $('#toggleButton').text('Show Vendor Dropdown');
            } else {
                $('#employee_dropdown, #employee_dropdown2, #employee_dropdown3').fadeOut(function() {
                    $(this).addClass('d-none');
                });
                $('#vendor_dropdown, #vendor_dropdown2, #vendor_dropdown3').removeClass('d-none').fadeIn();

                $('#emp_code').val(null).trigger('change');
                $('#emp_title').val('');

                $('#toggleButton').text('Show Employee Dropdown');
            }
            showEmployeeDropdown = !showEmployeeDropdown;
        });




        $(document).ready(function() {

            // responsive table


            // $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass(
            //     'btn btn-primary mr-1');
        });

        //Submit Form
        //-----------------------------------------------------------------------
        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#journal_voucher")[0]);
            var url = "{{ route('manual-jv-bpv-post') }}";

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false,
                contentType: false,

                beforeSend: function() {
                    $('.loader').show();
                    $('#save').prop('disabled', true);

                },

                complete: function() {
                    $('.loader').hide();
                    $('#save').prop('disabled', false);

                },

                success: function(data) {
                    if (!data.status) {
                        // $('#save').prop('disabled', false);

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
                        $('#jv_no').val(data.id)
                        $('#trans_no').val(data.id)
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
            window.location.href = "{{ route('manual-jv-bpv-create') }}";
        });


        var sub_gl = @json($sub_gl);
        var wtr = @json($wtr);

        var inst_dept = @json($institute_department_list);
        var institute = @json($institute);

        const disableSelectOptions = (selector) => {
            const selectElement = $(selector);
            selectElement.empty().append(`<option value="" disabled selected>No Data Found</option>`);
        };

        function updateWtrvalue(selected) {
            var selectedValue = selected.value;
            var rowIndex = selected.name.match(/\d+/)[0];
            console.log(rowIndex)

            selected_item = $(`[name="items[${rowIndex}][wtr]"]`).val()

            $(`[name="items[${rowIndex}][old_wtr_id]"]`).val('');
            $(`[name="items[${rowIndex}][tax_item]"]`).val('');
            $(`[name="items[${rowIndex}][tax_rate]"]`).val('');
            $(`[name="items[${rowIndex}][id]"]`).val('');

            console.log(selected_item, "item")
            if (selected_item) {

                var filtered = wtr.find(function(item) {
                    return item.tax_id === selected_item;
                });
                console.log(filtered)

                if (filtered) {
                    $(`[name="items[${rowIndex}][old_wtr_id]"]`).val(filtered.old_wtr_id);
                    $(`[name="items[${rowIndex}][tax_item]"]`).val(filtered.tax_item);
                    $(`[name="items[${rowIndex}][tax_rate]"]`).val(filtered.tax_rate);
                    $(`[name="items[${rowIndex}][id]"]`).val(filtered.id);
                } else {
                    $(`[name="items[${rowIndex}][old_wtr_id]"]`).val('');
                    $(`[name="items[${rowIndex}][tax_item]"]`).val('');
                    $(`[name="items[${rowIndex}][tax_rate]"]`).val('');
                    $(`[name="items[${rowIndex}][id]"]`).val('');
                }
            } else {
                $(`[name="items[${rowIndex}][old_wtr_id]"]`).val('');
                $(`[name="items[${rowIndex}][tax_item]"]`).val('');
                $(`[name="items[${rowIndex}][tax_rate]"]`).val('');
                $(`[name="items[${rowIndex}][id]"]`).val('');
            }
        }


        function appendInstOptions(selected) {
            const selectedInstitute = $('[name="assign_company"]').val();

            if (selectedInstitute.length > 0) {
                const filteredDepartment = institute.filter(department => department.company_code === selectedInstitute);

                const selectElement = $(`[name^="items"][name$="[institute_id]"]`);
                selectElement.empty().append('<option value="">--------- Select ---------</option>');

                if (filteredDepartment.length > 0) {
                    filteredDepartment.forEach(department => {
                        selectElement.append(
                            `<option value="${department.institute_code}">${department.institute_code}-(${department.institute_name})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name^="items"][name$="[institute_id]"]`);
                    disableSelectOptions(`[name^="items"][name$="[department_id]"]`);
                }
            } else {
                disableSelectOptions(`[name^="items"][name$="[institute_id]"]`);
                disableSelectOptions(`[name^="items"][name$="[department_id]"]`);
            }
        }


        function appendWtr(selected) {

            const selectElement = $(`[name^="items"][name$="[wtr]"]`);
            selectElement.empty().append('<option value="">--------- Select ---------</option>');

            if (wtr.length > 0) {
                wtr.forEach(wtr => {
                    selectElement.append(
                        `<option value="${wtr.tax_id}">${wtr.tax_item}-(${wtr.tax_rate})</option>`
                    );
                });
            } else {
                disableSelectOptions(`[name^="items"][name$="[wtr]"]`);
                // disableSelectOptions(`[name^="items"][name$="[department_id]"]`);
            }

        }

        function appendSubGlOptions(selected) {
            const selectedInstitute = $('[name="assign_company"]').val();

            if (selectedInstitute.length > 0) {
                const filteredSubGl = sub_gl.filter(gl => gl.company === selectedInstitute);

                const selectElement = $(`[name^="items"][name$="[sub_gl_acc_code]"]`);
                selectElement.empty().append('<option value="">--------- Select ---------</option>');

                if (filteredSubGl.length > 0) {
                    filteredSubGl.forEach(gl => {
                        selectElement.append(
                            `<option value="${gl.sub_gl_acc_code}">${gl.sub_gl_acc_code}-(${gl.sub_gl_acc})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name^="items"][name$="[sub_gl_acc_code]"]`);
                }
            } else {
                disableSelectOptions(`[name^="items"][name$="[sub_gl_acc_code]"]`);
            }

            appendInstOptions(selected);
            appendWtr(selected);
        }

        function appendDepartemntOptions(selected) {
            const rowIndex = selected.name.match(/\d+/)[0];
            const selectedInstitute = $(`[name="items[${rowIndex}][institute_id]"]`).val();

            if (selectedInstitute.length > 0) {
                const filteredDepartment = inst_dept.filter(department => department.institute_code === selectedInstitute);

                const selectElement = $(`[name="items[${rowIndex}][department_id]"]`);
                selectElement.empty().append('<option value="">--------- Select ---------</option>');

                if (filteredDepartment.length > 0) {
                    filteredDepartment.forEach(department => {
                        selectElement.append(
                            `<option value="${department.department_code}">${department.department_code}-(${department.department_name})</option>`
                        );
                    });
                } else {
                    disableSelectOptions(`[name="items[${rowIndex}][department_id]"]`);
                }
            } else {
                disableSelectOptions(`[name="items[${rowIndex}][department_id]"]`);
            }
        }


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });



        var companies = @json($company_list);
        var employee = @json($employee);
        var institute = @json($institute);
        var vendor = @json($vendor);
        var selectedCompanyaddrow = [];

        $(document).ready(function() {


            $('#link').change(function() {
                let isMultiple = $(this).val().trim() === 'multiple';
                $('.multi-jv').toggle(isMultiple);
                $('#ref_type').toggle(!isMultiple);
            });

            $('#type').change(function() {
                let isBR = $(this).val().trim() === 'BR';
                $('.studentId').toggle(isBR);
            });





            // $("#totalInput1").text('0.00');

            // $("#totalInput2").text('0.00');

            // $("#totalInput3").text('0.00');

            $("#totalInput4").text('0.00');

            $("#totalInput5").text('0.00');


            const updateSelectOptions = (selector, data, valueKey, textKey) => {
                const selectElement = $(selector);
                selectElement.empty();
                if (data.length > 0) {
                    selectElement.append(`<option value="" selected>--------- Select ---------</option>`);
                    $.each(data, function(index, option) {
                        let text = option[textKey] ? ` -(${option[textKey]})` : '';
                        selectElement.append(
                            `<option value="${option[valueKey]}">${option[valueKey]}${text}</option>`
                        );
                    });
                } else {
                    selectElement.append(`<option value="" disabled selected>No data found</option>`);
                }
            };


            function TotalPrice() {
                // var totalWTR = 0;
                // var totalWTRdr = 0;
                // var totalWTRcr = 0;
                var totalCr = 0;
                var totalDr = 0;

                $("#example5 tbody tr").each(function() {
                    // var quantity = parseFloat($(this).find('.input1').val()) || 0;
                    // var amount1 = parseFloat($(this).find('.input2').val()) || 0;
                    // var amount2 = parseFloat($(this).find('.input3').val()) || 0;
                    var amount3 = parseFloat($(this).find('.input4').val()) || 0;
                    var amount4 = parseFloat($(this).find('.input5').val()) || 0;

                    // totalWTR += quantity;
                    // totalWTRdr += amount1;
                    // totalWTRcr += amount2;
                    totalCr += amount3;
                    totalDr += amount4;
                });

                $("#totalInput4").text(totalCr.toFixed(2));
                $("#totalInput44").val(totalCr);

                $("#totalInput5").text(totalDr.toFixed(2));
                $("#totalInput55").val(totalDr);

            }

            $(document).on('input', '.input4, .input5', function() {
                // Prevent negative values
                let value = parseFloat($(this).val());
                if (value < 0) {
                    $(this).val(0);
                }
                TotalPrice();
            });


            $('#comp_code').change(function() {
                var selectedCompany = $(this).val();

                selectedCompanyaddrow.push($(this).val());

                if (selectedCompanyaddrow.length > 1) {
                    selectedCompanyaddrow.shift();
                }

                const foundCompany = companies.find(item => item.company_code === selectedCompany)
                const compname = foundCompany ? foundCompany.company_name : null;
                console.log(compname)
                $('#company_title').val(compname);
                $('#vendor_title').val('');
                $('#emp_title').val('');


                if (selectedCompany.length > 0) {

                    $('#vendor_title').empty();
                    $('#emp_title').empty();

                    var filteredvendor = vendor.filter(function(vendor) {
                        return vendor.assign_company === selectedCompany;
                    });

                    if (filteredvendor.length > 0) {
                        $('#titleOfVendor').empty();
                        updateSelectOptions(`[name="vendor_id"]`,
                            filteredvendor, 'id', 'vendor_company_name');

                    } else {
                        disableSelectOptions('#titleOfVendor');
                        $('#vendor_title').prop('disabled', true);
                    }

                    if (employee.length > 0) {
                        $('#emp_code').empty();
                        updateSelectOptions(`[name="emp_id"]`,
                            employee, 'emp_id', 'emp_name');

                    } else {
                        disableSelectOptions('#emp_code');
                        $('#emp_title').prop('disabled', true);
                    }
                } else {
                    disableSelectOptions('#titleOfVendor');
                    disableSelectOptions('#emp_code');
                    disableSelectOptions(`[name^="items"][name$="[department_id]"]`);
                }
            });



            $('#titleOfVendor').change(function() {
                var selectedVendor = $(this).val();
                const foundvendor = vendor.find(item => item.id === selectedVendor)
                const vendorname = foundvendor ? foundvendor.vendor_company_name : null;
                $('#vendor_title').val(vendorname);
                $('#pay_to').val(vendorname)

            });

            $('#emp_code').change(function() {
                var selectedEmp = $(this).val();
                const foundemp = employee.find(item => item.emp_id === selectedEmp)
                const empname = foundemp ? foundemp.emp_name : null;
                $('#emp_title').val(empname);
                $('#pay_to').val(empname)

            });

            function initializeStudentSelect(selector) {
        $(selector).select2({
            placeholder: 'Search for a student',
            ajax: {
                url: '/get-students',
                type: 'GET',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term };
                },
                processResults: function (data) {
                    return {
                        results: data.map(student => ({
                            id: student.student_id,
                            text: `${student.student_name} (${student.student_id})`
                        }))
                    };
                },
                cache: true,
                error: function (xhr, status, error) {
                    console.error('Error fetching students:', error);
                }
            },
            minimumInputLength: 3
        }).on('change', function () {
            let selectedStudent = $(this).val();
            console.log("Selected student ID:", selectedStudent);
            // Perform additional actions when student is selected
        });
    }


            let showLoader = false;
            var rowIndex = 0;

            $('.multi-jv').hide()

            async function addNewRow() {
                if (showLoader) {
                    $('#loader').show();
                }

                try {
                    // await new Promise(resolve => setTimeout(resolve, 150));

                    var selectedCompanyCode = $('[name="assign_company"]').val();

                    var filteredProject = sub_gl.filter(project => project.company === selectedCompanyCode);
                    var filteredInst = institute.filter(inst => inst.company_code === selectedCompanyCode);

                    var newRow = `
                                <tr>
                                <td style="text-align:center;padding: 18px;">
                                    <input type="checkbox" class="deleteRowbyCheckbox">
                                </td>`
                    if ($('#link').val() == 'multiple') {
                        newRow += `           <td align="center"     class="multi-jv">
                                    <input type="number"  class="multi-jv expened-text submitted " min="0" style="min-width: 140px" name="items[${rowIndex}][ref_no]" placeholder="JV / INV NO">
                                </td>`
                    }

                    if ($('#type').val() == 'BR') {
    newRow += `
    <td align="center" class="studentId">
        <select class="form-select custom-select select2 student-id submitted"
                style="text-align:center;" 
                name="items[${rowIndex}][student_id]">
            <option value="" selected>------ Select ------</option>
        </select>
    </td>`;
}
                    newRow += `  <td align="center">
                                    <select class="form-select custom-select select2 subgl_listing submitted" style="text-align:center;" name="items[${rowIndex}][sub_gl_acc_code]">
                                        <option value="">--------- Select ---------</option>
                                        ${filteredProject.map(project => `<option value="${project.sub_gl_acc_code}">${project.sub_gl_acc_code}-(${project.sub_gl_acc})</option>`).join('')}
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="items[${rowIndex}][institute_id]" onchange="appendDepartemntOptions(this)">
                                        <option value="">--------- Select ---------</option>
                                        ${filteredInst.map(inst => `<option value="${inst.institute_code}">${inst.institute_code}-(${inst.institute_name})</option>`).join('')}
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="items[${rowIndex}][department_id]">
                                        <option value="">--------- Select ---------</option>
                                    </select>
                                </td>
                                <td align="center">
                                    <select class="form-select custom-select select2 submitted" style="text-align:center;" name="items[${rowIndex}][wtr]"onchange="updateWtrvalue(this)" >
                                        <option value="">--------- Select ---------</option>
                                        ${wtr.map(wtr => `<option value="${wtr.tax_id}">${wtr.tax_item}-(${wtr.tax_rate})</option>`).join('')}
                                    </select>
                                    <div class="d-none">
                                         <input type="text" name="items[${rowIndex}][old_wtr_id]">
                                         <input type="text" name="items[${rowIndex}][tax_item]">
                                         <input type="text" name="items[${rowIndex}][tax_rate]">
                                         <input type="text" name="items[${rowIndex}][id]">
                                    </div>
                                </td>
                        
                                <td align="center">
                                    <input type="number" class="expened-text submitted input4" min="0" style="min-width: 140px" name="items[${rowIndex}][debit_amount]" placeholder="Debit Amount">
                                </td>
                                <td align="center">
                                    <input type="number" name="items[${rowIndex}][credit_amount]" min="0" placeholder="Credit Amount" class="expened-text input5 submitted">
                                </td>
                                 <td align="center">
                                    <input type="number" name="items[${rowIndex}][item_id]" min="0" placeholder="item id from cms" class="expened-text input5 submitted">
                                </td>
                                 <td align="center">
                                    <input type="number" name="items[${rowIndex}][quantity]" min="0" placeholder="quantity" class="expened-text input5 submitted">
                                </td>
                                 <td align="center">
                                    <input type="date" name="items[${rowIndex}][delivery_date]" min="0" placeholder="Credit Amount" class="expened-text input5 submitted">
                                </td>
                                 <td align="center">
                                    <input type="text" name="items[${rowIndex}][invoice]" min="0" placeholder="inovice no" class="expened-text input5 submitted">
                                </td>
                                 <td align="center">
                                    <input type="date" name="items[${rowIndex}][invoice_date]" min="0" placeholder="Credit Amount" class="expened-text input5 submitted">
                                </td>
                               <td align="center">
    <textarea required name="items[${rowIndex}][description]" placeholder="Description for line item .............................................................................................................................." class="expened-text submitted" rows="4" cols="50"></textarea>
</td>

                            </tr>
                         `;
                    // <td align="center">
                    //             <input type="number" class="form-control submitted input2" min="0" style="min-width: 153px" name="items[${rowIndex}][wht_dr]" placeholder="WHT Amount Dr">
                    //         </td>
                    //         <td align="center">
                    //             <input type="number" class="form-control submitted input3" min="0" style="min-width: 153px" name="items[${rowIndex}][wht_cr]" placeholder="WHT Amount Cr">
                    //         </td>
                    rowIndex++;

                    $('#example5 tbody').append(newRow);

                    $('.select2').select2();
                    initializeStudentSelect('.student-id');
                } catch (error) {
                    console.error('Error adding new row:', error);
                } finally {
                    $('#loader').hide();
                }
            }

            $(document).on('click', '#add_new_row', async function() {
                if ($('#company_title').val()) {
                    showLoader = true;
                    await addNewRow();
                    showLoader = false;
                } else {
                    alert('Please select a company, otherwise the row will not expand.');
                }
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();
                $('#SelectAllRow').prop('checked', false);

                if ($('#example5 tbody tr').length === 0) {
                    addNewRow();
                }
            });

        })
    </script>
@endsection

@extends('layout.finance_main')
@section('title', 'PETTY CASH REIMBURSEMENT ADVICE')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11"> --}}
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

        /* button.btn.btn-info {
                                                                                                                                                                                                                                                                                                                                                                                                                            padding-left: 9.2px;
                                                                                                                                                                                                                                                                                                                                                                                                                            padding-right: 9px;
                                                                                                                                                                                                                                                                                                                                                                                                                        } */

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
            max-width: 800px;
            background-color: #fefefe;
            padding: 20px;
            position: relative;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #aaa;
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

        .departing {
            display: none;
        }

        .fixed-header .page-wrapper,
        .fixed-layout .page-wrapper {
            padding-top: 17px !important;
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

    <div class="card">

        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Accounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>Petty Cash Reimbursement Advice</h4>
                    </div>
                </div>
            </div>

            {{-- container --}}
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

            <div class="">
                <form id="proposed_annual_budget">
                    @csrf
                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                        <button type="submit" id="create_form" class="btn btn-primary">Create New</button>
                        <button type="submit" id="save" value="save" class="btn btn-primary">Save</button>
                        <button type="button" id="print" onclick="print_pdf()" class="btn btn-primary"
                            disabled>Print</button>
                        <button id="view" class="btn btn-primary">Listing</button>
                    </div>

                    <div id="fileModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal()">&times;</span>
                            <div id="fileViewer"></div>
                        </div>
                    </div>
                    <div class="loader"></div>

                    <input type="hidden" name="saved_as" id="saved_as" value=''>
                    <input type="hidden" name="total_amount" id="total_amount" value='0'>
                    <input type="hidden" name="pab_no">

                    <div class="form">

                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #16365c !important;}">
                            <div class="row justify-content-center align-items-center g-2">

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">PCRA No.</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="text" class="form-control custom-placeholder submitted"
                                                placeholder="PCRA No" name="pcra_no" readonly id="pcra_no"
                                                value="{{ $pcra_no }}"
                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Date :</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="date" id="date" placeholder="Date"
                                                class="form-control submitted" value=""
                                                style="height: 32px !important;" disable>
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="calendar-icon"><i
                                                        class="fas fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                            style="border-inline: 9px solid #16365c !important; }">
                            <div class="row justify-content-center align-items-center g-2">
                                <div class="col-md-3">
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">From date</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="from_date" id="from_date" placeholder="from_date"
                                                class="form-control submitted" value=""
                                                style="height: 32px !important;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">To date</label>
                                        <div class="input-group mb-0 form-input">
                                            <input type="date" name="to_date" id="to_date" placeholder="to_date"
                                                class="form-control submitted" value=""
                                                style="height: 32px !important;">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                </div>

                                <div class="col-md-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Company</h6>
                                </div>

                                <div class="col-md-3">
                                    <select name="assign_company" id="check_assign_company"
                                        class="form-control form_wrapper select2 submitted" required>
                                        <option value="" disabled selected>Select</option>
                                        @foreach ($companies as $item)
                                            <option value="{{ $item->company_code }}">
                                                {{ $item->company_code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-7">
                                    <input type="text" style="text-align: left;" placeholder="Company Title"
                                        id="company_title" class="form-control submitted" disabled>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Project</h6>
                                </div>

                                <div class="col-sm-3">
                                    <select name="assign_project" id="check_assign_project"
                                        class="form-control form_wrapper select2 submitted" required disabled>
                                        <option value="" disabled selected>Select</option>
                                    </select>
                                </div>

                                <div class="col-md-7">
                                    <input type="text" style="text-align: left;" placeholder="Project Title"
                                        id="project_title" class="form-control submitted" readonly disabled>
                                </div>

                                <div class="col-sm-2">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Institue Unit</h6>
                                </div>

                                <div class="col-sm-3">
                                    <select name="assign_institute" id="check_assign_institute"
                                        class="form-control form_wrapper select2 submitted" required disabled>
                                        <option value="" disabled selected>Select</option>
                                    </select>
                                </div>

                                <div class="col-md-7 ">
                                    <input type="text" style="text-align: left;" placeholder="Institute Title"
                                        id="institute_title" class="form-control submitted" readonly disabled>
                                </div>

                                <div class="col-sm-2 departing">
                                    <h6 class="mb-0 font-weight-bold" style="text-align: right;">Department</h6>
                                </div>
                                @php
                                    $department = DB::table('acc_department')
                                        ->where('faculty_code', 'ADMIN')
                                        ->where('company_code', 'HU')
                                        ->get();
                                    //  dd($department);
                                @endphp
                                <div class="col-sm-10 departing">
                                    <select name="assign_department" id="check_assign_department"
                                        class="form-control form_wrapper select2 submitted col-sm-10">
                                        <option value="" selected>Select</option>
                                        @foreach ($department as $item)
                                            <option value="{{ $item->department_code }}">{{ $item->department_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>



                                <div class="col-md-12">
                                    <div class="col-md-12">
                                        <div class="form-group " style="text-align: right;">
                                            <a href="#myDataTable" class="mt-4 button" id="load_data">Load
                                                Data</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Company Code Row -->
                        <div class="row mb-2 align-items-center border py-2 rounded row-with-shadow"
                            style="
                        /* border: 3px solid; */
                        border-block: 9px solid #16365c !important;">

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Petty Cash Account</h6>
                            </div>

                            <div class="col-sm-3">
                                <select name="assign_petty_cash_account" id="check_assign_petty_cash_account"
                                    class="form-control form_wrapper select2 submitted" required>
                                    <option value="" selected>Select</option>
                                    @foreach ($petty_cash_acc as $item)
                                        <option value="{{ $item->sub_gl_acc_code }}">
                                            {{ $item->sub_gl_acc }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-7">
                                <input type="text" style="text-align: left;" placeholder="Petty Cash Account Title"
                                    id="petty_cash_account_title" class="form-control submitted" readonly disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right; ">Description</h6>
                            </div>

                            <div class="col-sm-7">
                                <input type="text" style="text-align: start;border-width: 1px;border-color: #aaaaaa;"
                                    placeholder="description" id="description" name="description"
                                    class="form-control text-start submitted">
                            </div>

                            <div class="col-sm-1">
                                <h6 class="mb-0 font-weight-bold" style="text-align: center; ">Amount</h6>
                            </div>

                            <div class="col-sm-2">
                                <input type="text" style="text-align: left !important;" placeholder="Amount"
                                    name="amount" id="amount" class="form-control text-center submitted" readonly
                                    disabled>
                            </div>

                            <div class="col-sm-2">
                                <h6 class="mb-0 font-weight-bold submitted" style="text-align: right;">Payment Mode</h6>
                            </div>

                            <div class="col-sm-3">
                                <select name="assign_payment_mode" id="check_assign_payment_mode"
                                    class="form-control form_wrapper select2 submitted" required disabled>
                                    <option value="" selected>Select</option>
                                    {{-- <option value="cash">Cash</option> --}}
                                    <option value="cheque">Cheque</option>
                                    <option value="online">Online</option>
                                </select>
                            </div>

                            <div class="col-sm-1">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;" id='emp_label'>Emp code</h6>
                            </div>

                            <div id="assign_code" class="col-sm-2">
                                <select name="assign_code" id="check_assign_code"
                                    class="form-control form_wrapper select2 submitted" required>
                                    <option value="" selected>Select</option>
                                    @foreach ($employees as $item)
                                        <option value="{{ $item->emp_id }}">
                                            {{ $item->emp_id }}
                                        </option>branch
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-sm-4">
                                <input type="text" style="text-align: left;" placeholder="Name by code"
                                    id="code_title" class="form-control submitted" readonly disabled>
                            </div>

                            <div class="col-sm-1 hide-input">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Bank Title</h6>
                            </div>

                            <div class="col-sm-3 hide-input">
                                <input type="text" style="text-align: left;" placeholder="Name by code"
                                    id="bank_title" class="form-control submitted" readonly name="bank_title">
                            </div>

                            <div class="col-sm-1 hide-input">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Branch code</h6>
                            </div>

                            <div class="col-sm-3 hide-input">
                                <input type="text" style="text-align: left;" placeholder="Name by code"
                                    id="branch_code" class="form-control submitted" readonly name="branch_code">
                            </div>

                            <div class="col-sm-1 hide-input">
                                <h6 class="mb-0 font-weight-bold" style="text-align: right;">Account No.</h6>
                            </div>

                            <div class="col-sm-3 hide-input">
                                <input type="text" style="text-align: left;" placeholder="Name by code"
                                    id="account_no" class="form-control submitted" readonly name="account_no">
                            </div>

                        </div>

                        <div class="table-responsive m-t-40">
                            <table id="myDataTable"
                                class="appendrowtable display nowrap table table-hover table-responsive table-striped table-bordered"
                                style="width:100%">
                                <thead
                                    style="color: white;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            background: #16365c;">
                                    <tr>
                                        <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                                        <th>PCV No.</th>
                                        <th>Department / Cost Center</th>
                                        <th>Items code</th>
                                        <th>Title of items</th>
                                        <th>Measurement of Unit</th>
                                        <th>Quantity</th>
                                        <th>Per QTY budget</th>
                                        <th>Total Buget Amount</th>
                                        <th>Remarks</th>
                                        <th><a href="#myDataTable" class="button" onclick="getAll()">All</a></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <td style="text-align:center;padding: 18px;">
                                        <input type="checkbox" class="deleteRowbyCheckbox">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][pcv]" readonly
                                            class="expened-text submitted" value="">
                                    </td>

                                    <td align="center">
                                        <select class="form-select  select2  submitted" style="text-align:center;"
                                            name="items[0][department_id]">
                                            <option value="">Select</option>
                                        </select>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][items_code]" readonly
                                            id="list_items_code[0]" class="expened-text submitted">
                                    </td>

                                    <td align="center">
                                        <select class="form-select  select2  submitted" style="text-align:center;"
                                            name="items[0][title_of_item]" onchange="updateItemsCode(this)">
                                            <option value="">Select</option>
                                        </select>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][measurement_of_unit]" readonly
                                            class="expened-text submitted">
                                    </td>

                                    <td align="center">
                                        <div class="quantity">
                                            <button class="minus" type="button" aria-label="Decrease"
                                                name="minus[0]">-</button>
                                            <input type="number" minlength="0" class="input-box input1 submitted"
                                                value=0 name="items[0][total_qty]" inputattr="0" min="1"
                                                max="1000" onchange="getTotal(this)">
                                            <button class="plus" type="button" aria-label="Increase"
                                                name="plus[0]">+</button>
                                        </div>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][per_qty_budget]"
                                            class="expened-text submitted" onchange="getTotal(this)">
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][total_budget_amount]"
                                            class="expened-text submitted" readonly>
                                    </td>

                                    <td align="center">
                                        <input type="text" name="items[0][remarks]" class="expened-text submitted">
                                    </td>

                                    <td align="center">
                                        <a href="#" class="button" onclick="viewBill(0)">View Bill</a>
                                    </td>

                                    {{-- </td> --}}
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
                                        <th>Total Amount</th>
                                        <th id="total"></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>

                            <button type="button" id="deleteSelected" class="btn btn-danger"><svg
                                    xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                    height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                </svg>Delete
                            </button>

                        </div>
                    </div>

                </form>
            </div>

            <div class="card show_table" style="display: none">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div class="table-responsive  scrollitm-t-40">
                        <table id="example23"
                            class="display nowrap text-center table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">

                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>PCRA No.</th>
                                    <th>Company</th>
                                    <th>Project</th>
                                    <th>Institute</th>
                                    <th>Pety Cash Account</th>
                                    <th>Item</th>
                                    <th>Total</th>
                                    <th>level 1</th>
                                    <th>level 2</th>
                                    <th>level 3</th>
                                    {{-- <th>JV</th>
                                    <th>BPV</th> --}}
                                </tr>
                            </thead>

                            <tbody>

                                @php
                                    $count = 1;
                                    $total_amount = 0;
                                @endphp

                                @foreach ($pettycashreimbursements as $key => $item)
                                    @php
                                        $total_amount += $item->total_amount;
                                    @endphp

                                    <tr>
                                        <td>
                                            <a target="_blank"
                                                href="/acc/pettycash/reimbursementadvice/pdf/{{ $item->pcra_no }}">
                                                <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                            </a>
                                        </td>
                                        <td>{{ $item->pcra_no }}</td>
                                        <td>{{ $item->company_name }}</td>
                                        <td> {{ $item->project_code }}</td>
                                        <td> {{ $item->institute_code }}</td>
                                        <td>{{ $item->sub_gl_acc }}</td>
                                        <td>{{ $item->items }}</td>
                                        <td>{{ $item->total_amount }}</td>
                                        @foreach ($item->levels as $val)
                                            @if ($val->status == 'approved')
                                                <td><button class="badge badge-success">approved</button></td>
                                            @elseif ($val->status == 'revert')
                                                <td><button class="badge badge-danger">revert</button></td>
                                            @elseif ($val->status == 'pending')
                                                <td><button class="badge badge-warning">pending</button></td>
                                            @elseif ($val->status == 'rejected')
                                                <td><button class="badge badge-danger">reject</button></td>
                                            @elseif ($val->status == 'wait')
                                                <td><button class="badge badge-info">wait</button></td>
                                            @endif
                                        @endforeach
                                        {{-- <td>
                                        @if(isset($item->jv_no))
                                        <a target="_blank" href="/acc/pettycash/journalvoucher/pdf/{{ $item->jv_no }}">
                                            <button class="btn btn-warning">JV</button>

                                    </a>
                                    @else
                                    NOT created
                                            @endif
                                        </td>
                                        <td>
                                            @if(isset($item->bpv_no))
                                            <a target="_blank" href="/acc/bankpayment/pdf/{{ $item->bpv_no }}">
                                           <button class="btn btn-success">BPV</button>
                                        </a>
                                        @else
                                        NOT created
                                                @endif
                                            </td> --}}

                                        @php
                                            $count++;
                                        @endphp
                                    </tr>
                                @endforeach

                            </tbody>


                        </table>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let selectedFile = [];

            function handleFileSelect(rowIndex) {
                const fileInput = document.getElementById(`file${rowIndex}`);
                selectedFile[rowIndex] = fileInput.files[0];
            }

            function viewBills(rowIndex) {
                const modal = document.getElementById('fileModal');
                const fileViewer = document.getElementById('fileViewer');

                const fileName = selectedFile[rowIndex];

                const baseUrl = "{{ asset('/public/petty_cash/voucher') }}";
                const fileUrl = `${baseUrl}/${fileName}`;

                if (fileName.endsWith('.jpg') || fileName.endsWith('.jpeg')) {
                    // Open image in modal
                    fileViewer.innerHTML = `<img src="${fileUrl}" alt="Image">`;

                    modal.style.display = 'block';
                } else if (fileName.endsWith('.pdf')) {
                    // Open image in modal

                    window.open(fileUrl, '_blank');

                } else {
                    fileViewer.innerHTML = `<h3>no file attached</h3>`;

                    modal.style.display = 'block';
                }
                //     // Handle other file types or show an error message
                //     console.error("Unsupported file type");
                // }
            }

            // Display image in modal
            function getAll() {
                if (selectedFile.length !== 0) {
                    $.ajax({
                        type: 'POST',
                        url: '/acc/pettycash/mergepdf',
                        data: {
                            files: selectedFile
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

            function closeModal() {
                const modal = document.getElementById('fileModal');

                // Close modal
                modal.style.display = 'none';
            }
        </script>
        <script>
            function getTotal(selected = 0, index = 0) {

                if (index) {
                    rowIndex = index
                } else {
                    var selectedValue = selected.value;

                    var rowIndex = selected.name.match(/\d+/)[0];
                }

                qty = $(`[name="items[${rowIndex}][total_qty]"]`).val()

                budget = $(`[name="items[${rowIndex}][per_qty_budget]"]`).val()

                if (qty && budget) {
                    total = parseFloat(qty) * parseFloat(budget)

                    $(`[name="items[${rowIndex}][total_budget_amount]"]`).val(total)
                    calculateTotalBudget()
                }
            }

            function calculateTotalBudget() {
                var totalBudget = 0;

                // Iterate through each row in the table body
                $('#myDataTable tbody tr').each(function() {
                    // Get the quantity and per quantity budget values for the current row
                    // var quantity = parseFloat($(this).find('input[name^="items["][name$="[total_qty]"]').val()) || 0;
                    var Budget = parseFloat($(this).find('input[name^="items["][name$="[total_budget_amount]"]')
                        .val()) || 0;

                    // Calculate the row's total budget and add it to the overall total
                    var rowTotal = Budget;
                    totalBudget += rowTotal;
                });
                console.log(totalBudget, "total");
                // Update the total budget in the table footer
                // $('#totalInput1').text(totalBudget.toFixed(2));
                $('#total').html(totalBudget.toFixed(2));
                $('#total_amount').val(totalBudget.toFixed(2))
                $('#amount').val(totalBudget.toFixed(2))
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

        {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}

        <script>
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
                var formData = new FormData($("#proposed_annual_budget")[0]);
                var url = "{{ route('pettyCashReimbursementAdvice-store') }}";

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

                var pcra_no = $('#pcra_no').val();
                // alert(pcra_no);

                var url = '/acc/pettycash/reimbursementadvice/pdf/' + pcra_no;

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

                        swal.fire('Reimbursement Advice Downloaded',
                            data.message, "success");
                        var blob = new Blob([data], {
                            type: 'application/pdf'
                        });

                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'pcra.pdf';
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
                window.location.href = "{{ route('pettyCashReimbursementAdvice-create') }}";
            });


            $(document).ready(function() {
                selected_file = []
                rowIndex = 0;
                length = 1;
                var department = [];
                var items = [];
                var companies = @json($companies);
                $('#emp_label').hide()
                $('#code_title').hide()
                $('#assign_code').hide()
                $('.hide-input').hide()
                // $('#tbody_1').hide()
                // $('#tbody_2').hide()
                // $('#tbody_3').hide()
                // $('#tfoot_1').hide()
                // $('#tfoot_2').hide()
                // $('#tfoot_3').hide()

                var projects = @json($projects);
                var institutes = @json($institutes);
                var petty_cash_acc = @json($petty_cash_acc);
                var dataTable = $('#myDataTable').DataTable({

                    dom: 'r',

                    ordering: false,

                });

                $(document).on('click', 'button[name^="minus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                    var $value = parseFloat($input.val());

                    if ($value > 0) {
                        $value = $value - 1;
                        $input.val($value);
                    }
                    getTotal(0, inputId)
                    calculateTotalBudget()
                });

                //plus
                $(document).on('click', 'button[name^="plus"]', function() {
                    var button = $(this);
                    var inputId = button.attr('name').match(/\[(.*?)\]/)[1];
                    var $input = $(`input[name="items[${inputId}][total_qty]"]`);

                    var $value = parseFloat($input.val());
                    $value = $value + 1;

                    $input.val($value);
                    getTotal(0, inputId)
                    calculateTotalBudget()
                });

                var todayDate = new Date().toISOString().split('T')[0];
                $('#date').val(todayDate);

                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#check_assign_petty_cash_account').change(function() {
                    var selectedpettycashaccountCode = $(this).val();

                    const foundPettyCashAccount = petty_cash_acc.find(item => item.sub_gl_acc_code ===
                        selectedpettycashaccountCode)
                    const acc_name = foundPettyCashAccount ? foundPettyCashAccount.sub_gl_acc : null;
                    const acc_code = foundPettyCashAccount ? foundPettyCashAccount.sub_gl_acc_code : null;
                    // console.log(compname)
                    $('#petty_cash_account_title').val(acc_name + "(" + acc_code + ")")
                })


                $('#check_assign_payment_mode').change(function() {

                    if ($(this).val() === 'online' || $(this).val() === 'cheque') {
                        $('#emp_label').show()
                        $('#code_title').show()
                        $('#assign_code').show()
                        if ($(this).val() === 'cheque') {
                            $('.hide-input').hide();

                            $(`#bank_title`).val('')
                            $(`#branch_code`).val('')
                            $(`#account_no`).val('')
                        }

                    } else {
                        // $('.hide-column').hide();
                        $('#emp_label').hide()
                        $('#code_title').hide()
                        $('#assign_code').hide()
                        $('.hide-input').hide()

                        $('#code_title').val('')
                        $('#assign_code').val("")
                        $(`#bank_title`).val("")
                        $(`#branch_code`).val("")
                        $(`#account_no`).val("")
                        // for (var i = 0; i < selectedFile.length; i++) {
                        //     $(`[name="items[${i}][bank_title]"]`).val()
                        //     $(`[name="items[${i}][branch_code]"]`).val()
                        //     $(`[name="items[${i}][account_no]"]`).val()

                        // }
                    }
                })

                $('#check_assign_company').change(function() {
                    var selectedCompanyCode = $(this).val();

                    const foundCompany = companies.find(item => item.company_code === selectedCompanyCode)
                    const compname = foundCompany ? foundCompany.company_name : null;
                    console.log(compname)
                    $('#company_title').val(compname)
                    if (selectedCompanyCode) {
                        $('#check_assign_institute').prop('disabled', false);

                        $('#check_assign_institute').empty();

                        var filteredinstitute = institutes.filter(function(institute) {
                            return institute.company_code === selectedCompanyCode;
                        });

                        if (filteredinstitute.length > 0) {
                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>Select</option>');
                            $('#check_assign_institute').append('<option value=""   selected>Select</option>');

                            $.each(filteredinstitute, function(index, institute) {
                                $('#check_assign_institute').append('<option value="' + institute
                                    .institute_code + '">' +
                                    institute.institute_code +
                                    '</option>');
                            });

                            $('#institute_title').prop('disabled', false);
                        } else {

                            $('#check_assign_institute').append(
                                '<option value="" disabled selected>No data found</option>');

                            $('#institute_title').prop('disabled', true);
                        }
                    } else {

                        $('#check_assign_institute').prop('disabled', true);
                        $('#institute_title').prop('disabled', true);
                    }
                })

                $('#check_assign_project').change(function() {
                    var selectedprojectCode = $(this).val();

                    const foundproject = projects.find(item => item.project_code === selectedprojectCode)
                    const projectname = foundproject ? foundproject.project_name : null;
                    console.log(compname)
                    $('#project_title').val(projectname)

                })

                $('#check_assign_institute').change(function() {
                    var selectedinstituteCode = $(this).val();
                    const foundinstitute = institutes.find(item => item.institute_code ===
                        selectedinstituteCode)
                    const institutename = foundinstitute ? foundinstitute.institute_name : '';
                    if (selectedinstituteCode == 'ADMIN') {
                        $('.departing').show()
                    }
                    $('#institute_title').val(institutename)

                    if (selectedinstituteCode) {

                        $('#check_assign_project').prop('disabled', false);

                        $('#check_assign_project').empty();

                        var filteredprojects = projects.filter(function(projects) {
                            return projects.institute_code === selectedinstituteCode;
                        });

                        if (filteredprojects.length > 0) {
                            $('#check_assign_project').append('<option value="" disabled>Select</option>');

                            $.each(filteredprojects, function(index, projects) {
                                $('#check_assign_project').append('<option value="' + projects
                                    .project_code + '" ' + (index === 0 ? 'selected' : '') + '>' +
                                    projects.project_code +
                                    '</option>');
                                if (index == 0) {
                                    $('#project_title').val(filteredprojects[0].project_name)
                                }
                            });

                            $('#project_title').prop('disabled', false);

                        } else {
                            $('#check_assign_project').append(
                                '<option value="" disabled selected>No data found</option>');
                            $('#project_title').prop('disabled', true);
                        }
                    }
                });

                // $('#save').click(function() {
                //     console.log('you click submit');

                //     $('#saved_as').val('active');
                //     $('#proposed_annual_budget').submit();
                // })

                $('#check_assign_code').change(function() {
                    if ($(this).val()) {
                        $.ajax({
                            type: 'POST',
                            url: '/acc/pettycash/reimbursementadvice/getEmployeeBankDetails',
                            data: {
                                emp_code: $(this).val()
                            },
                            success: function(data) {

                                $('#code_title').val(data.data.emp_name)
                                console.log(selectedFile.length, 'globl')
                                if ($('#check_assign_payment_mode').val() == 'online') {

                                    $('.hide-input').show();

                                    $(`#bank_title`).val(data.data.bank_title ? data.data
                                        .bank_title :
                                        'not found')
                                    $(`#branch_code`).val(data.data.branch_code ? data.data
                                        .branch_code : 'not found')
                                    $(`#account_no`).val(data.data.account_no ? data.data
                                        .account_no :
                                        'not found')
                                }

                                // if (data.data.bank_title) {
                                //     dataTable.column(2).visible(true);

                                // }
                                // if (data.data.branch_code) {
                                //     dataTable.column(3).visible(true);

                                // } if (data.data.account_no) {
                                //     dataTable.column(4).visible(true);
                                // }

                            }
                        })
                    }

                })
                $('#load_data').on('click', function() {
                    rowIndex = 0;
                    filtered_institutes = []
                    filtered_depart = []
                    filtered_faculty = []
                    filtered_projects = []
                    total = 0
                    var from_date = $('#from_date').val();
                    var to_date = $('#to_date').val();
                    var company = $('#check_assign_company').val()
                    console.log(company)
                    var project = $('#check_assign_project').val()
                    console.log(project)
                    var institute = $('#check_assign_institute').val()
                    var department = $('#check_assign_department').val()

                    console.log(institute)
                    if (from_date && to_date && project && company && institute) {
                        $.ajax({
                            type: 'POST',
                            url: '/acc/pettycash/reimbursementadvice/getData',
                            data: {
                                from_data: from_date,
                                to_date: to_date,
                                company: company,
                                project: project,
                                institute: institute,
                                department: department
                            },

                            beforeSend: function() {
                                $('.loader').show();
                            },

                            complete: function() {
                                $('.loader').hide();
                            },
                            success: function(data) {
                                selectedFile = []
                                $('#check_assign_payment_mode').prop('disabled', false);
                                console.log(data)
                                department = data.department;
                                items = data.all_items
                                console.log(items, 'abcd')
                                $('#myDataTable tbody').empty()
                                $.each(data.data, function(index, data) {

                                    $.each(data.items, function(index, item) {

                                        selectedFile[rowIndex] = item.bill
                                        var newRow = '<tr>';
                                        // Step 1: Checkbox
                                        newRow += `
                                                        <td style="text-align:center;padding: 18px;">
                                                            <input type="checkbox" class="deleteRowbyCheckbox">
                                                        </td>`;

                                        newRow += ` <td   align="center">
                                    <input type="text" name="items[${rowIndex}][pcv]" readonly class="expened-text" value="${data.pcv_no}">
                                </td>`
                                        //     newRow += ` <td id="title${rowIndex}" class="hide-column"  align="center">
                                //     <input type="text" name="items[${rowIndex}][bank_title]" readonly class="expened-text" >
                                // </td>`
                                        //     newRow += ` <td  id="branch${rowIndex}" class="hide-column"   align="center">
                                //     <input type="text" name="items[${rowIndex}][branch_code]" readonly class="expened-text" >
                                // </td>`
                                        //     newRow += ` <td class="hide-column" align="center" id="account${rowIndex}">
                                //     <input type="text" name="items[${rowIndex}][account_no]" readonly class="expened-text">
                                // </td>`
                                        //2
                                        newRow += `
                                                        <td align="center">
                                                            <select class="form-select custom-select select2 dept_listing"
                                                                style="text-align:center;" name="items[${rowIndex}][department_id]">
                                                                <option value="">Select</option>`



                                        newRow +=
                                            `<option value="${item.department_code}" selected>${item.department_name}</option>`;

                                        newRow += ` </select>
                                                        </td>`;
                                        //3

                                        newRow += `
                                                        <td align="center"  id="list_items_code">
                                                            <input type="text" name="items[${rowIndex}][items_code]" readonly value="${item.item_code}"
                                                                class="expened-text">
                                                        </td>`;
                                        //7
                                        newRow += `
                                                        <td align="center" >
                                                            <select class="form-select custom-select select2 dept_listing"
                                                                style="text-align:center;" name="items[${rowIndex}][title_of_item]" onchange="getItems(this)">
                                                                <option value="">Select</option>`

                                        ;

                                        newRow +=
                                            ` <option value="${item.item_code}"  selected >${item.title_of_item}</option>`

                                        newRow += `  </select>
                                                        </td>`;
                                        //8
                                        newRow += `
                    <td align="center">
                        <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly value="${item.measurement_of_unit}"
                             class="expened-text">
                    </td>`;
                                        //9

                                        //12
                                        newRow += `
                    <td align="center">
                        <div class="quantity">
                            <button class="minus" type="button" aria-label="Decrease"
                            name="minus[${rowIndex}]">&minus;</button>
                            <input type="number" onchange="getTotal(this)" minlength="0" class="input-box input1" value="${item.quantity}"
                                name="items[${rowIndex}][total_qty]" inputattr="0"
                                min="1" max="1000" >
                            <button class="plus" type="button" aria-label="Increase"
                            name="plus[${rowIndex}]">&plus;</button>
        </div>
    </td>`;
                                        //13
                                        newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][per_qty_budget]" class="expened-text" value="${item.per_qty_budget}"
             required onchange="getTotal(this)">
    </td>`;
                                        //14
                                        newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][total_budget_amount]" class="expened-text" value="${parseFloat(item.quantity) * parseFloat(item.per_qty_budget)}"
           readonly>
    </td>`;
                                        newRow += ` <input type="text" name="items[${rowIndex}][measurement_of_unit]"  readonly value="${item.measurement_of_unit}"
                             class="expened-text">`
                                        //15
                                        newRow += `
    <td align="center">
        <input type="text" name="items[${rowIndex}][remarks]" class="expened-text"   value="${item.remarks}" >
    </td>`;
                                        newRow += `
                                        <input type="hidden" value="${item.bill}" id="file${rowIndex}" name="items[${rowIndex}][bill]"
                                             >
                                    `
                                        newRow += `  <td align="center">
                                    <button class="button" onclick="viewBills(${rowIndex})">View Bill</button>
                                </td>`

                                        $('#myDataTable tbody').append(newRow);
                                        // $(`#title${rowIndex}`).css('display', 'none')
                                        // $(`#branch${rowIndex}`).css('display', 'none')
                                        // $(`#account${rowIndex}`).css('display', 'none')
                                        total = total + (parseFloat(item.quantity) *
                                            parseFloat(item.per_qty_budget))
                                        $('.select2').select2();
                                        $('#amount').val(total)
                                        $('#total_amount').val(total)

                                        $('#total').html(total)
                                        // $('#myDatatable td:nth-child(1)').hide();

                                        rowIndex++;
                                    })
                                })
                                // $('.hide-column').hide()

                            }
                            // $('.hide-column').hide()
                        })

                        // $('.hide-column').hide()

                    } else {
                        alert('select the all required field before load')
                        $('.hide-column').hide()
                    }

                    $('.hide-column').hide()
                    $('#myDataTable tbody tr td.hide-column').hide();
                })
            })
        </script>
    @endsection

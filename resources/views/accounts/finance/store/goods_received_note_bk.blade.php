@extends('layout.main')

@section('title', 'GOODS RECEIVED NOTE')

@section('main')


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>


    <style>
        body {
            zoom: 90%;
        }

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

        button.btn.btn-info {

            /* padding-left: 9.2px;
                                                                                                                                                                                                                                                                                                                                                                    padding-right: 9px; */
        }

        label.mb-0.font-weight-bold {
            font-size: 16px;
        }

        .col-md-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8.5%; */
        }

        .col-sm-1 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8%; */
        }

        .col-sm-2 {
            padding-bottom: 6px;
            border-bottom: 1px solid #edf1f5;
            /* max-width: 8%; */
        }

        .col-md-3 {
            padding-bottom: 4px;
        }

        .col-sm-3 {
            padding-bottom: 4px;
        }

        /* .col-md-8 {
                                                                                                                                                                                                                                            margin-left: -9px;
                                                                                                                                                                                                                                            padding-left: 0px;
                                                                                                                                                                                                                                            padding-bottom: 4.3px;
                                                                                                                                                                                                                                        } */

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
            text-align: center;

        }

        .select2 {
            text-align: center;
            width: 100% !important;
            min-width: 200px;
            max-width: 100% !important;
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
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background-color: #007ee5;
            color: #fff;
            border: none !important;
            cursor: pointer;
            font-size: 20px;
            width: 30px;
            height: 30px;
            text-align: center;
            transition: background-color 0.2s;
        }

        .quantity button:hover {
            background-color: #01c0c8;
        }

        .input-box {
            width: 45px;
            text-align: center;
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
        }

        .odd {
            display: none !important;
        }


        .expened-text {
            min-width: 200px;
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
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
            text-align: center;
            font-size: 16px;
            border-radius: 6px;
            padding: 14px 32px;
            border: none;
            font-weight: 600;
            background-color: #007ee5;
            color: white;
            cursor: pointer;
            width: 35%;
        }

        .formbold-btn:hover {
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.05);
        }

        .vertical-responsive-container {
            display: flex;
            flex-direction: column;
            height: 100%;
            max-height: 100%;
        }

        .vertical-responsive-content {
            flex-grow: 1;
            overflow-y: auto;
            /* Enable vertical scrolling if content overflows */
        }

        .fileItem {
            display: grid;
            grid-template-columns: auto auto;
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px 10px;
            margin-bottom: 5px;
        }

        .fileName {
            overflow: hidden;
            white-space: normal;
            word-wrap: break-word;
            margin-right: 10px;
        }

        .p-info {
            margin-bottom: 5px;
            font-weight: 500;
        }
    </style>


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            {{-- <h4 class="text-themecolor">Letter Of Indent</h4> --}}
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Goods Received Note</li>
                </ol>
                {{-- <a href="{{ route('vt-form') }}" class="btn btn-success d-lg-block m-l-15">
            <i class="fa fa-plus-circle"></i> Create Voucher Type</a> --}}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                </symbol>
                <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                </symbol>
                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </symbol>
            </svg>
            @if (session()->has('success'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                        aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    {{ session()->get('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px" height="16px"
                                    role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <form method="POST" id="goods_received_note" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-10" style="padding-right: 0; padding-left: 0;">
                <div class="card">

                    <div class="card-body">
                        <div class="p-3">
                            <h1 class="text-center title" style="font-weight: 700;">PURCHASE MANAGEMENT SYSTEM</h1>
                            <h2 class="text-center titlecomp font-weight-bold" id="titlecomp"></h2>
                            <h3 class="text-center title font-weight-bold">GOODS RECEIVED NOTE</h3>
                        </div>

                        {{-- container --}}

                        <div class="">

                            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">

                                <button class="btn btn-dropbox" id="create_form">Create New</button>
                                <button class="btn btn-dropbox" id="save" type="submit" name="submit_type"
                                    value="save">Save</button>
                                <button type="submit" class="btn btn-dropbox" name="submit_type" value="save_as_draft">Save
                                    As Draft</button>
                                <button type="button" id="print" onclick="print_pdf()"
                                    class="btn btn-dropbox nav-link button" disabled>Print</button>
                            </div>

                            <div class="container mb-3 justify-content-center border pt-0 py-2 rounded row-with-shadow"
                                style="border-inline: 9px solid #16365c !important;">
                                <div class="row justify-content-center align-items-center g-2">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">GRN No.</label>
                                            <div class="input-group mb-0 form-input">
                                                <input type="text" class="form-control custom-placeholder"
                                                    placeholder="GRN No" name="grn_no" readonly id="grn_no"
                                                    style="border: 2px solid #c1c1c1; height: 32px !important;"
                                                    value="{{ $grn_no }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">

                                        <label class="mb-0 font-weight-bold">Fetch Data by Created PO No.</label>
                                        <div class="form-group" style="display: inline-table;">

                                            <div class="input-group mb-0">
                                                <select class="form-select custom-select select2 submitted"
                                                    style="max-width: 70px !important" id="Po"
                                                    style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                    <option value="" selected>--- Select PO ---</option>
                                                </select>
                                            </div>

                                        </div>

                                        <button class="btn btn-success" type="button" id="loadDataBtn">Enter</button>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="mb-0 font-weight-bold">Posting Date :</label>
                                            <div class="input-group mb-0 form-input submitted">
                                                <input type="date" name="posting_date" id="datePicker"
                                                    placeholder="Posting Date" class="form-control"
                                                    style="height: 32px !important;" readonly>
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
                                style="/* border: 3px solid; */border-block: 9px solid #16365c !important;">
                                <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                    <h6 class="mb-0 font-weight-bold">Company</h6>
                                </div>
                                <div class="col-md-3">
                                    @php
                                        $company_list = DB::select('select * from acc_companies');
                                    @endphp
                                    <select class="form-select custom-select select2 form-select2 submitted"
                                        id="comp_code" name="company_code">
                                        <option value="">--------- Select ---------</option>
                                        @foreach ($company_list as $key => $val)
                                            <option value="{{ $val->company_code }}"
                                                data-company-name="{{ $val->company_name }}"
                                                @if ($r_comp_code == $val->company_code) selected @endif>
                                                {{ $val->company_code }} ({{ $val->company_name }})
                                            </option>
                                        @endforeach
                                    </select>

                                </div>

                                <div class="col-md-5" style="">
                                    <input type="text" placeholder="Company Title" id="company_title"
                                        class="form-control" disabled>
                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Invoice No.</h6>
                                </div>
                                <div class="col-md-2" style="padding: 1px;" id="" style="">

                                    <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                        <input type="text" class="form-control custom-placeholder submitted"
                                            placeholder="Invoice No." name="invoice_no"
                                            style="border: 2px solid #c1c1c1;">
                                    </div>
                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Title Of Vendor</h6>
                                </div>

                                <div class="col-sm-3">
                                    <select class="form-select custom-select select2 form-select2 submitted"
                                        id="titleOfVendor" name="vendor_id">
                                        <option value="">--------- Select ---------</option>
                                    </select>

                                </div>

                                <div class="col-md-5">
                                    <input type="text" placeholder="Vendor Title" id="vendor_title"
                                        class="form-control" disabled>
                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Invoice Date.</h6>
                                </div>
                                
                                <div class="col-md-2" style="padding: 1px;" id="" style="">

                                    <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                        <input type="date" class="form-control custom-placeholder submitted"
                                            placeholder="Invoice Date." name="invoice_date" id="invoiceDate"
                                            style="border: 2px solid #c1c1c1;">
                                    </div>


                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                </div>

                                <div class="col-sm-3">
                                    <select class="form-select custom-select select2 form-select2 submitted" readonly
                                        id="group_acc_code" name="group_acc_id">
                                        <option value="">--------- Select ---------</option>

                                    </select>
                                    @if ($errors->first('group_acc_id'))
                                        <div class="text-danger">
                                            {{ $errors->first('group_acc_id') }}
                                        </div>
                                    @endif
                                </div>


                                <div class="col-md-5">

                                    <input type="text" placeholder="Expense Account Title" id="group_title"
                                        class="form-control" disabled>

                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">DC No.</h6>
                                </div>
                                <div class="col-md-2" style="padding: 1px;" id="" style="">

                                    <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                        <input type="text" class="form-control custom-placeholder submitted"
                                            placeholder="DC No." name="dc_no" id="dcNo"
                                            style="border: 2px solid #c1c1c1;">
                                    </div>

                                    @if ($errors->first('dc_no'))
                                        <div class="text-danger">
                                            {{ $errors->first('dc_no') }}
                                        </div>
                                    @endif

                                </div>


                                <div class="col-md-1">
                                    <h6 class="mb-0 font-weight-bold">Description</h6>
                                </div>
                                <div class="col-md-8">

                                    <div class="input-group mb-1">
                                        <input type="text" class="form-control submitted" required
                                            placeholder="Enter Description" name="description" id="check_description">

                                    </div>
                                    @if ($errors->first('description'))
                                        <div class="text-danger">
                                            {{ $errors->first('description') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-sm-1">
                                    <h6 class="mb-0 font-weight-bold">Delivery Date.</h6>
                                </div>
                                <div class="col-md-2" style="padding: 1px;" id="" style="">

                                    <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                        <input type="date" class="form-control custom-placeholder submitted"
                                            placeholder="Delivery Date." name="delivery_date" id="deliveryDate"
                                            style="border: 2px solid #c1c1c1;">
                                    </div>

                                    @if ($errors->first('dc_no'))
                                        <div class="text-danger">
                                            {{ $errors->first('dc_no') }}
                                        </div>
                                    @endif

                                </div>

                            </div>


                            <div class="table-responsive m-t-40">
                                <div align="right">
                                    <button id="addRowButton" type="button" class="btn btn-primary">
                                        <i class="fa fa-plus"></i> Add Row
                                    </button>
                                </div>
                                <table id="example5"
                                    class=" display nowrap table table-hover table-responsive table-striped table-bordered"
                                    style="width:100%">
                                    <thead style="    color: white;
                        background: #16365c;">

                                        <tr>
                                            <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow">
                                            </th>
                                            <th>PO No.</th>
                                            <th>Project</th>
                                            <th>institute</th>
                                            <th>Department</th>
                                            <th>Item Code</th>
                                            <th>Title Of Item</th>
                                            <th>Brand</th>
                                            <th>Measurement of Unit</th>
                                            <th>Qty Received</th>
                                            <th>Unit/Qty Price</th>
                                            <th>Total Purchased Price</th>
                                            <th>Item Specification</th>
                                            <th class="d-none">Satisfactory Comments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="text-align:center;padding: 18px;">
                                                <input type="checkbox" class="deleteRowbyCheckbox">

                                            </td>
                                            <td align="center">
                                                <input type="number" name="voucher[0][po_no]" style="min-width: 124px"
                                                    placeholder="PO No." class="form-control submitted">
                                            </td>
                                            <td align="center">
                                                <select class="form-select custom-select select2 project_listing submitted"
                                                    id="project_code" style="text-align:center;"
                                                    name="voucher[0][project_id]">
                                                    <option value="" see>Select</option>
                                                </select>
                                            </td>
                                            <td align="center">
                                                <select class="form-select custom-select select2 i_listing submitted"
                                                    id="i_code" style="text-align:center;"
                                                    name="voucher[0][institute_id]">
                                                    <option value="">Select</option>
                                                </select>

                                                <div style="display: none !important">
                                                    <select
                                                        class="form-select custom-select select2 form-select2 faculty_listing submitted"
                                                        id="faculty_code">
                                                        <option value="">--------- Select ---------</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td align="center">
                                                <select class="form-select custom-select select2 dept_listing submitted"
                                                    id="dept_code" style="text-align:center;"
                                                    name="voucher[0][department_id]">
                                                    <option value="">Select</option>
                                                </select>
                                            </td>
                                            <td align="center">
                                                <input type="text" class="form-control submitted"
                                                    style="min-width: 140px" id="itemCode" name="voucher[0][item_code]"
                                                    placeholder="Item Code..." readonly>
                                            </td>
                                            <td align="center">
                                                <input type="text" class="expened-text submitted" id="searchInput"
                                                    name="voucher[0][item]" placeholder="Choose Item...">
                                            </td>
                                            <td align="center">
                                                <input type="text" name="voucher[0][brand]" placeholder="Brand"
                                                    class="expened-text submitted">
                                            </td>
                                            <td align="center">
                                                <input type="text" id="measurementUnit"
                                                    placeholder="Measurement of Unit" readonly
                                                    class="form-control submitted" style="min-width: 150px">
                                                <input type="hidden" id="measurementUnitCode"
                                                    name="voucher[0][measurement_of_unit_code]">

                                            </td>
                                            <td align="center">
                                                <div class="quantity">
                                                    <button class="minus" type="button"
                                                        aria-label="Decrease">&minus;</button>
                                                    <input type="number" minlength="0"
                                                        class="input-box input1 submitted" name="voucher[0][qty_received]"
                                                        placeholder="0.00" id="input10" inputattr="0" min="1">
                                                    <button class="plus" type="button"
                                                        aria-label="Increase">&plus;</button>
                                                </div>
                                            </td>
                                            <td align="center">
                                                <input type="number" name="voucher[0][qty_price]" placeholder="0.00"
                                                    min="1" style="min-width: 124px" minlength="0"
                                                    class="form-control input3 submitted" inputattr="0" id="input30">
                                            </td>
                                            <td align="center">
                                                <input type="number" name="voucher[0][total_purchase_price]"
                                                    placeholder="0.00" min="1" minlength="0"
                                                    class="form-control input4 submitted" inputattr="0" readonly
                                                    id="input40">
                                            </td>

                                            <td align="center">
                                                <input type="text" name="voucher[0][item_specification]"
                                                    placeholder="Item Specification" class="expened-text submitted">
                                            </td>
                                            <td align="center" class="d-none">
                                                <input type="text" name="voucher[0][satisfactory_comment]"
                                                    placeholder="Satisfactory Comments" class="expened-text submitted">
                                            </td>

                                        </tr>
                                    </tbody>
                                    <tfoot style="color: white;background: #16365c;">
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th>Total Amount</th>
                                            <th id="totalInput1"></th>
                                            <th></th>
                                            <th id="totalInput2"></th>
                                            <th></th>
                                            <th class="d-none"></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <input type="hidden" name="totalInput1" id="totalInput11">
                                <input type="hidden" name="totalInput2" id="totalInput22">
                                <button type="button" id="deleteSelected" class="btn btn-dribbble"><svg
                                        xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                        height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                        <path
                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                        <path
                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                    </svg>Delete
                                </button>

                            </div>

                            <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded d-none row-with-shadow"
                                style="
                                    /* border: 3px solid; */
        border-inline: 9px solid #16365c !important;
    }
                          ">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="mb-0 font-weight-bold">Remarks in term of Not Satisfied but can be
                                            used /
                                            Not Satisfied should be returned:</label>
                                        <textarea name="remarks" class="form-control" id="" cols="30" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-2" style="padding-right: 0;">

                <div class="p-3" style="background: #16365c;color: white;margin-bottom: 2px;">
                    <h4 class="text-center title font-weight-bold">Documents Attached:</h4>
                </div>
                <div class="card overflow-auto" style="margin-bottom: 0;max-height: 100%;">
                    <!-- Letter Of Indent -->
                    <div class="card" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Letter Of Indent</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="letterOfIndentFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addLetterOfIndentFileBtn" type="button" class="badge badge-primary"><i
                                        class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                <span id="removeLetterOfIndentFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>
                    <!-- Purchase Order -->
                    <div class="card " style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Purchase Order</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="purchaseOrderFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addPurchaseOrderFileBtn" type="button" class="badge badge-primary"><i
                                        class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                <span id="removePurchaseOrderFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>

                    <!-- Request for Quotation -->
                    <div class="card " style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Request for Quotation</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="requestForQuotationFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addRequestForQuotationFileBtn" type="button" class="badge badge-primary"><i
                                        class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                <span id="removeRequestForQuotationFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>
                    <!-- Received Quotation -->
                    <div class="card " style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Received Quotation</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="receivedQuotationFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addReceivedQuotationFileBtn" type="button" class="badge badge-primary"><i
                                        class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                <span id="removeReceivedQuotationFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>
                    <!-- Email of RFQ -->
                    <div class="card " style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Email of RFQ</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="emailOfRFQFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addEmailOfRFQFileBtn" type="button" class="badge badge-primary"><i
                                        class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                <span id="removeEmailOfRFQFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>
                    <!-- Comparative Statement -->
                    <div class="card " style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Comparative Statement</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="comparativeStatementFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addComparativeStatementFileBtn" type="button" class="badge badge-primary"><i
                                        class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add File</span>
                                <span id="removeComparativeStatementFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>
                    <!-- Minutes of Purchase Committee -->
                    <div class="card " style="margin-bottom: 0;">
                        <div class="p-1" style="background: #16365c; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Minutes of Purchase
                                Committee</h5>
                        </div>
                        <div class="card-body" style="padding-bottom: 12px;">
                            <ul id="minutesOfPurchaseCommitteeFileList" class="list-unstyled"></ul>
                            <div class="row" style="display: inline-block;">
                                <span id="addMinutesOfPurchaseCommitteeFileBtn" type="button"
                                    class="badge badge-primary"><i class="fa fa-plus-circle"
                                        style="margin-right: 3px;"></i>Add File</span>
                                <span id="removeMinutesOfPurchaseCommitteeFilesBtn" type="button"
                                    class="badge badge-danger">Remove</span>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </div>
    </form>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Include select2 CSS and JS files -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        function measureTextWidth(input) {
            const style = window.getComputedStyle(input, null);
            const text = input.value || input.placeholder;
            const element = document.createElement('canvas');
            let context = element.getContext("2d");
            context.font = style.font;
            const width = context.measureText(text).width;
            return (
                parseInt(style.borderLeftWidth) +
                parseInt(style.paddingLeft) +
                Math.ceil(width) +
                1 +
                parseInt(style.paddingRight) +
                parseInt(style.borderRightWidth)
            );
        }

        function handleInputChange(event) {
            const input = event.target;
            input.style.width = measureTextWidth(input) + 'px';
        }

        function handleItemSelection(event) {
            const input = event.target;
            input.style.width = measureTextWidth(input) + 'px';
        }

        document.addEventListener('input', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('change', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('click', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleItemSelection(event);
            }
        });

        document.addEventListener('keyup', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('blur', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        document.addEventListener('focus', function(event) {
            const target = event.target;
            if (target.classList.contains('expened-text')) {
                handleInputChange(event);
            }
        });

        //submit form
        //-----------------------------------------------------------------------
        $("#save").click(function() {
            $('#saved_as').val('active');
            var formData = new FormData($("#goods_received_note")[0]);
            var url =
                "{{ route('submit-grn') }}"; // the script where you handle the form input.

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false, // Important! Prevent jQuery from automatically processing the data
                contentType: false,

                beforeSend: function() {
                    $('.loader').show();
                },
                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.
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

            return false; // avoid to execute the actual submit of the form.
        });
        //-----------------------------------------------------------------------

        function print_pdf() {

            var grn_no = $('#grn_no').val();
            // alert(grn_no);

            var url = '/goods/received/notes/pdf/' + grn_no;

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

                    swal.fire('Goods Received Note Downloaded',
                        data.message, "success");
                    var blob = new Blob([data], {
                        type: 'application/pdf'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'grn.pdf';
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
            window.location.href = "{{ route('goodsreceivednote') }}";
        });


        $(document).ready(function() {


            function checkFileName(fileInput, prefix) {
                var fileName = fileInput.val().split('\\').pop();
                return fileName.toLowerCase().startsWith(prefix.toLowerCase());
            }

            function removeFileItem(fileItem) {
                fileItem.remove();
            }

            function showAlert(message) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message
                });
            }

            function setupAddFileButton(addBtnId, fileListId, fileClass, prefix, documentName) {
                $('#' + addBtnId).on('click', function() {
                    var fileInput = $(
                        '<input type="file" name="files[]" class="form-control-file mb-2 fileInput ' +
                        fileClass + '">');
                    var fileListItem = $(
                        '<li style="padding-bottom: 8px;display: inline-flex;" class="fileItem"></li>');
                    var checkbox = $('<input type="checkbox" class="fileCheckbox">');

                    fileListItem.append(fileInput);
                    fileListItem.append(checkbox);

                    $('#' + fileListId).append(fileListItem);
                });

                $('#' + fileListId).on('change', '.fileInput', function() {
                    var fileInput = $(this);
                    var fileName = fileInput.val().split('\\').pop();
                    var isValid = false;

                    if (fileInput.hasClass(fileClass)) {
                        isValid = checkFileName(fileInput, prefix);
                    }

                    if (isValid) {
                        $(this).parent().append('<span class="fileName" style="font-weight: 500;">' +
                            fileName + '</span>');
                        $(this).hide();
                        $(this).siblings('.removeFileBtn').show();
                    } else {
                        $(this).parent().find('.fileName').remove(); // Remove previous error message
                        showAlert('Please select a file starting with "' + documentName + '".');
                        $(this).val('');
                    }
                });
            }

            function setupRemoveFileButton(removeBtnId, fileListId) {
                $('#' + removeBtnId).on('click', function() {
                    $('#' + fileListId).find('.fileItem').each(function() {
                        var checkbox = $(this).find('.fileCheckbox');
                        if (checkbox.prop('checked')) {
                            removeFileItem($(this));
                        }
                    });
                });
            }

            // Setup Remove File Buttons
            setupRemoveFileButton('removeRequestForQuotationFilesBtn', 'requestForQuotationFileList');
            setupRemoveFileButton('removeReceivedQuotationFilesBtn', 'receivedQuotationFileList');
            setupRemoveFileButton('removeEmailOfRFQFilesBtn', 'emailOfRFQFileList');
            setupRemoveFileButton('removeComparativeStatementFilesBtn', 'comparativeStatementFileList');
            setupRemoveFileButton('removeMinutesOfPurchaseCommitteeFilesBtn', 'minutesOfPurchaseCommitteeFileList');
            setupRemoveFileButton('removeLetterOfIndentFilesBtn', 'letterOfIndentFileList');
            setupRemoveFileButton('removePurchaseOrderFilesBtn', 'purchaseOrderFileList');


            // Setup Add File Buttons with SweetAlert2 alerts for each document section
            setupAddFileButton('addLetterOfIndentFileBtn', 'letterOfIndentFileList', 'letterOfIndentFile',
                'letter_of_indent', 'letter_of_indent');
            setupAddFileButton('addPurchaseOrderFileBtn', 'purchaseOrderFileList', 'purchaseOrderFile',
                'purchase_order', 'purchase_order');
            setupAddFileButton('addRequestForQuotationFileBtn', 'requestForQuotationFileList',
                'requestForQuotationFile', 'request_for_quotation', 'request_for_quotation');
            setupAddFileButton('addReceivedQuotationFileBtn', 'receivedQuotationFileList', 'receivedQuotationFile',
                'received_quotation', 'received_quotation');
            setupAddFileButton('addEmailOfRFQFileBtn', 'emailOfRFQFileList', 'emailOfRFQFile', 'email_of_rfq',
                'email_of_rfq');
            setupAddFileButton('addComparativeStatementFileBtn', 'comparativeStatementFileList',
                'comparativeStatementFile', 'comparative_statement', 'comparative_statement');
            setupAddFileButton('addMinutesOfPurchaseCommitteeFileBtn', 'minutesOfPurchaseCommitteeFileList',
                'minutesOfPurchaseCommitteeFile', 'minutes_of_purchase_comittee',
                'minutes_of_purchase_comittee');


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#addFileBtn').on('click', function() {
                var fileInput =
                    '<li style="padding-bottom: 8px;" class="fileItem"><input type="file" name="files[]" class="form-control-file mb-2 fileInput"><button class="btn btn-danger btn-sm removeFileBtn" style="padding: 1px 5px 1px 5px;">Remove</button></li>';
                $('#fileList').append(fileInput);
            });

            $('#fileList').on('click', '.removeFileBtn', function() {
                $(this).parent().remove();
            });

            $('#fileList').on('change', '.fileInput', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).parent().append('<span class="fileName" style="font-weight: 500;">' + fileName +
                    '</span>');
                $(this).hide();
                $('#addFileBtn').show();
            });

            $(document).on('change', '#comp_code', function() {
                var companyAccId = $(this).val();
                $.ajax({
                    url: "{{ url('/acc/company/name') }}",
                    method: "POST",
                    data: {
                        'companyAccId': companyAccId
                    },
                    success: function(data) {
                        $(".project_listing").html('');
                        $(".project_listing").append(data.oUnit);
                        $(".faculty_listing").empty();

                        $(".faculty_listing").html(data.faculty);
                        $(".i_listing").empty();

                        $(".i_listing").html(data.institute);
                    }
                });
            });

            $(document).on('click', '#addRowButton', function(e) {
                e.preventDefault();
                addNewRow();
            });

            function addNewRow() {
                count = $('#example5 tbody tr').length;
                CompCode = $('#comp_code').val();
                ProjectCode = $('#project_code').val();
                InsCode = $('#i_code').val();
                selectedGroupAccCode = $('#group_acc_code').val();
                Faculty_Code = $("#faculty_code").val();
                $.ajax({
                    url: "{{ route('append-row-goods-receivedNote') }}",
                    type: "GET",
                    dataType: 'json',
                    data: {
                        'group_acc_code': selectedGroupAccCode,
                        'company_code': CompCode,
                        'p_code': ProjectCode,
                        'institute_code': InsCode,
                        'f_code': Faculty_Code,
                        'count': count
                    },
                    success: function(response) {

                        var appendRow = response.append_row;
                        var randomNumber = response.randnumber;

                        $("#example5 tbody").append(appendRow);
                        $('#searchInput' + randomNumber).autocomplete({
                            source: response.suggestions,
                            minLength: 1,
                            select: function(event, ui) {
                                var selectedItem = ui.item.value;
                                var selectedItemId = response.itemDetails.find(item => item
                                    .item === selectedItem).item_code;

                                $('#searchInput' + randomNumber).val(selectedItem);
                                $('#itemCode' + randomNumber).val(selectedItemId).prop(
                                    'readonly', true);

                                $.ajax({
                                    type: 'POST',
                                    url: "{{ route('letter-ofIndent-getMeasurementUnitCode') }}",
                                    data: {
                                        '_token': '{{ csrf_token() }}',
                                        'selectedItem': selectedItem
                                    },
                                    dataType: 'json',
                                    success: function(response) {
                                        $('#measurementUnit' + randomNumber)
                                            .val(response.measurement_of_unit)
                                            .prop('readonly', true);
                                        $('#measurementUnitCode' + randomNumber)
                                            .val(response
                                                .measurement_of_unit_code).prop(
                                                'readonly', true);
                                    },
                                    error: function(xhr, status, error) {
                                        console.error(error);
                                    }
                                });
                            }
                        }).on('input', function() {
                            var inputValue = $(this).val();
                            if (!inputValue) {
                                $('#itemCode' + randomNumber).val('').prop('readonly', false);
                                $('#measurementUnit' + randomNumber).val('').prop('readonly',
                                    false);
                                $('#measurementUnitCode' + randomNumber).val('').prop(
                                    'readonly', false);
                            }
                        });

                        $('#project_code' + randomNumber).select2();
                        $('#i_code' + randomNumber).select2();
                        $('#faculty_code' + randomNumber).select2();
                        $('#dept_code' + randomNumber).select2();
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }


            // $('#comp_code').change(function() {
            //     var selectedCompanyName = $(this).find(":selected").data('company-name');
            //     var selectedOption = $(this).find(':selected');
            //     updateDisabledInput(selectedOption, '#company_title');
            //     $('#titlecomp').val();
            //     $('#group_title').val('');
            //     $('#vendor_title').val('');

            //     if ($(this).val() === '') {
            //         $('.titlecomp').text('');
            //     } else {
            //         $('.titlecomp').text(selectedCompanyName);
            //     }

            //     var companyCode = $(this).val();

            //     $.ajax({
            //         url: "{{ url('/letter/indent/group-acc/by-company') }}",
            //         method: "POST",
            //         data: {
            //             'company_code': companyCode
            //         },
            //         success: function(data) {
            //             $("#group_acc_code").html(data.groupAccounts);

            //         }
            //     });

            //     $.ajax({
            //         type: 'POST',
            //         url: "{{ route('get_vendorcompany_dropdown') }}",
            //         data: {
            //             'company_code': companyCode
            //         },
            //         dataType: 'json',
            //         success: function(response) {
            //             $('#titleOfVendor').html(response.vendorCompany);
            //         },
            //         error: function(xhr, status, error) {
            //             console.error(error);
            //         }
            //     });
            // });

            $('#titleOfVendor').change(function() {
                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();

                $('#vendor_title').val(groupTitle).prop('disabled', true);
            });

            $('#group_acc_code').change(function() {
                var selectedGroupAccCode = $(this).val();
                var selectedOption = $(this).find(':selected');
                var groupTitle = selectedOption.text().trim().split('-')[0].trim();
                $('#group_title').val(groupTitle).prop('disabled', true);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('letter-ofIndent-getItemsByGroupAccCode') }}",
                    data: {
                        'group_acc_code': selectedGroupAccCode
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#searchInput').autocomplete({
                            source: response.suggestions,
                            minLength: 1,
                            select: function(event, ui) {
                                var selectedItem = ui.item.value;
                                var selectedItemId = response.itemDetails.find(
                                        item => item.item === selectedItem)
                                    .item_code;

                                $('#searchInput').val(selectedItem);
                                $('#itemCode').val(selectedItemId).prop('readonly',
                                    true);

                                $.ajax({
                                    type: 'POST',
                                    url: "{{ route('letter-ofIndent-getMeasurementUnitCode') }}",
                                    data: {
                                        'selectedItem': selectedItem
                                    },
                                    dataType: 'json',
                                    success: function(response) {
                                        $('#measurementUnit').val(
                                                response
                                                .measurement_of_unit)
                                            .prop('readonly', true);
                                        $('#measurementUnitCode').val(
                                            response
                                            .measurement_of_unit_code
                                        ).prop('readonly', true);
                                    },
                                    error: function(xhr, status, error) {
                                        console.error(error);
                                    }
                                });
                            }
                        }).on('input', function() {
                            var inputValue = $(this).val();
                            if (!inputValue) {
                                $('#itemCode').val('').prop('readonly', false);
                                $('#measurementUnit').val('').prop('readonly', false);
                                $('#measurementUnitCode').val('').prop('readonly',
                                    false);
                            }
                        });


                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });

            $('.select2').select2();

            $(document).on('change', '.project_listing', function() {
                var p_code = $(this).val();
                $.ajax({
                    url: "{{ url('/letter/indent/getinstitutebyproject') }}",
                    method: "POST",
                    data: {
                        'p_code': p_code
                    },
                    success: function(data) {
                        $(this).closest('tr').find(".i_listing").html(data.institute);
                    }.bind(this)
                });
            });

            $(document).on('change', '.faculty_listing', function() {
                var f_code = $(this).val();
                $.ajax({
                    url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                    method: "POST",
                    data: {
                        'f_code': f_code
                    },
                    success: function(data) {
                        $(this).closest('tr').find(".dept_listing").html(data.dept);
                    }.bind(this)
                });
            });

            $(document).on('change', '.i_listing', function() {
                var selectedOption = $(this).find(':selected');
                var instituteCode = selectedOption.val();
                var currentRow = $(this).closest('tr');

                $.ajax({
                    url: "{{ url('/letter/indent/getfacultybyinstitute') }}",
                    method: "POST",
                    data: {
                        'institute_code': instituteCode
                    },
                    success: function(data) {
                        currentRow.find(".faculty_listing").html(data.faculty);

                        var selectedFacultyOption = currentRow.find(".faculty_listing").find(
                            ':selected');
                        var selectedFacultyCode = selectedFacultyOption.val();

                        if (selectedFacultyCode !== '') {
                            $.ajax({
                                url: "{{ url('/letter/indent/getdeptbyfaculty') }}",
                                method: "POST",
                                data: {
                                    'f_code': selectedFacultyCode
                                },
                                success: function(deptData) {
                                    currentRow.find(".dept_listing").html(deptData
                                        .dept);
                                }
                            });
                        } else {
                            currentRow.find(".dept_listing").html(
                                '<option value="">Select Department</option>');
                        }
                    }
                });
            });

            function updateDisabledInput(selectedOption, inputFieldId) {
                var selectedText = selectedOption.text().trim();
                var companyName = selectedText.substring(selectedText.indexOf("(") + 1, selectedText.lastIndexOf(
                    ")"));
                $(inputFieldId).val(companyName).prop('disabled', true);
            }

            $(document).on('click', '.plus', function() {
                var inputValue = parseInt($(this).siblings('.input1').val()) || 0;
                $(this).siblings('.input1').val(inputValue + 1).trigger('input');
            });

            $(document).on('click', '.minus', function() {
                var inputValue = parseInt($(this).siblings('.input1').val()) || 0;
                if (inputValue > 0) {
                    $(this).siblings('.input1').val(inputValue - 1).trigger('input');
                }
            });

            $(document).on('input', '.input3', function() {
                calculateTotalPrice($(this));
                TotalPrice($(this));
            });

            $(document).on('input', '.input1', function() {
                calculateTotalPrice($(this));
                TotalPrice($(this));
            });

            function calculateTotalPrice(inputElement) {
                var row = inputElement.closest('tr');
                var unitPrice = parseFloat(row.find('.input3').val()) || 0;
                var quantity = parseInt(row.find('.input1').val()) || 0;
                var totalPrice = unitPrice * quantity;
                row.find('.input4').val(totalPrice.toFixed(2));
            }

            function TotalPrice() {
                let totalQtyReceived = 0.00;
                let totalAmount = 0.00; // New variable for total amount

                $("#example5 tbody tr").each(function() {
                    var quantity = parseInt($(this).find('.input1').val()) || 0;
                    var amount = parseFloat($(this).find('.input4').val()) ||
                        0; // Get the amount from input4
                    totalQtyReceived += quantity;
                    totalAmount += amount; // Update total amount
                });

                $("#totalInput11").val(totalQtyReceived); // Update totalQtyReceived input
                $("#totalInput1").text(totalQtyReceived); // Update totalQtyReceived in the tfoot

                $("#totalInput22").val(totalAmount.toFixed(2)); // Update total amount input
                $("#totalInput2").text(totalAmount.toFixed(2)); // Update total amount in the tfoot
            }


            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();

                $('#SelectAllRow').prop('checked', false);

                if ($('#example5 tbody tr').length === 0) {
                    addNewRow();
                }
                TotalPrice();
            });

        });
    </script>

@endsection

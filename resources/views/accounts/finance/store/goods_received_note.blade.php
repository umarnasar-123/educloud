@extends('layout.finance_main')
@section('title', 'GOODS RECEIVED NOTE')
@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    </head>
    </head>

    <style>
        i.fas.fa-print.mr-4:hover {
            color: #333f4f !important;
        }

        div#ui-datepicker-div {
            width: 350px;
        }

        button#form {
            display: none;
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
            --borderColor: #333f4f;
            --borderWidth: 0.1em !important;
            margin-block-end: 0.3em !important;
            margin-inline-start: 0.1em !important;
        }

        input#selectAllCheckbox {
            background: white;
        }

        .quantity {
            display: inline-flex;
            border: 1px solid black;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .quantity button {
            background: #333f4f;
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

        ::-webkit-scrollbar {
            width: 15px;
        }

        ::-webkit-scrollbar-track {
            box-shadow: inset 0 0 5px grey;
            /* border-radius: 10px; */
        }

        ::-webkit-scrollbar-thumb {
            background: #333f4f;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333F4F;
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

        form.form-box.form.pt-3:hover {
            box-shadow: 5px 5px 5px #333F4F;
            transition: all 0.9s ease;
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
            /* border-radius: 10px !important; */
        }

        /*
                                                                                        tr td:nth-child(4) {
                                                                                            text-align: left;
                                                                                        } */

        .form-box input:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            color: #333F4F;
        }

        .form-box input {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
            background: #fff !important;
        }

        .select2-container {
            border: 2px solid #333F4F !important;
            border-radius: 5px !important;
        }

        .select2-container:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 500;
            background: #fff;
            border-radius: 5px;
            color: #333F4F;
        }

        .Btn:hover {
            box-shadow: 0 3px 12px 0 #333F4F;
            transition: all 0.9s ease;
            font-weight: 600;
            background: #fff;
            color: #333F4F;
        }

        .Btn {
            background: #333F4F;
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
            background: #333f4f;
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

        .table thead tr th {
            font-size: 12px;
        }

        tbody tr td {
            font-size: 12px;
        }
    </style>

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

    <form id="goods_received_note">
        @csrf
        <div class="row">
            <div class="col-lg-10 form-width" style="padding-right: 0; padding-left: 0;">
                <div class="card">
                    <div class="card-body p-b-0">

                        <div class="tab-content">
                            <div class="tab-pane active" id="home7" role="tabpanel">
                                <div>

                                    <div class="form-head mb-2 text-center">
                                        <div class="white-box p-1">
                                            <h4>INVENTORY MANAGEMENT SYSTEM</h4>
                                            <h4 class="titlecomp" id="comp_title"></h4>
                                            <h4>@yield('title')</h4>
                                        </div>
                                    </div>

                                    <div class="nav nav-tabs" id="nav-tab" role="tablist"
                                        style="gap: 3px; display: grid !important; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40; padding-top: 10px; padding-bottom: 2%;">
                                        <button class="btn btn-dropbox Btn" type="button" id="create_form">Create
                                            New</button>
                                        <button class="btn btn-dropbox Btn" type="submit" name="submit_type" id="save"
                                            value="save">Save</button>
                                        {{-- <button type="submit" class="btn btn-dropbox Btn submitted" name="submit_type"
                                            value="save_as_draft">Save
                                            as
                                            Draft</button> --}}
                                        <button type="button" id="print" onclick="print_pdf()"
                                            class="btn btn-dropbox Btn nav-link button" disabled>Print</button>
                                        <button id="view" type="button" class="btn btn-primary">Listing</button>
                                        <button id="form" type="button" class="btn btn-primary">Form</button>
                                    </div>

                                    <div class="form">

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

                                                    <label class="mb-0 font-weight-bold">Fetch Data by Created PO
                                                        No.</label>
                                                    <div class= "form-group" style="display: inline-table;">

                                                        <div class="input-group mb-0">
                                                            <select class="form-select custom-select select2 submitted"
                                                                style="max-width: 70px !important" id="po"
                                                                name="po"
                                                                style="border: 2px solid #c1c1c1;height: 32px !important;">
                                                                <option value="" selected>--- Select PO ---</option>
                                                                @foreach ($po_list as $item)
                                                                    <option value="{{ $item->po_no }}">{{ $item->po_no }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-success" type="button"
                                                        id="loadDataBtn">Enter</button>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="mb-0 font-weight-bold">Posting Date :</label>
                                                        <div class="input-group mb-0 form-input">
                                                            <input type="date" name="posting_date" id="datePicker"
                                                                placeholder="Posting Date" class="form-control submitted"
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
                                            style="border-block: 9px solid #16365c !important;">

                                            <div class="col-md-1" style="padding-left: 10px;padding-right: 0;">
                                                <h6 class="mb-0 font-weight-bold">Company</h6>
                                            </div>

                                            <div class="col-md-3">
                                                <select class="form-select custom-select select2 form-select2 submitted"
                                                    id="comp_code" name="company_code">
                                                    <option value="">--------- Select ---------</option>
                                                    {{-- @foreach ($companies as $key => $val)
                                                        <option value="{{ $val->company_code }}"
                                                            data-company-name="{{ $val->company_name }}"
                                                            @if ($r_comp_code == $val->company_code) selected @endif>
                                                            {{ $val->company_code }} ({{ $val->company_name }})
                                                        </option>
                                                    @endforeach --}}
                                                </select>

                                            </div>

                                            <div class="col-md-5" style="">
                                                <input type="text" placeholder="Company Title" id="company_title"
                                                    class="form-control submitted" disabled>
                                            </div>

                                            <div class="col-sm-1" style="padding-left: 2px;padding-right: 2px;">
                                                <h6 class="mb-0 font-weight-bold">Invoice No.</h6>
                                            </div>

                                            <div class="col-md-2" style="padding: 1px;" id="" style="">
                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="text"
                                                        class="form-control custom-placeholder submitted"
                                                        placeholder="Invoice No." name="invoice_no"
                                                        style="border: 2px solid #c1c1c1;">
                                                </div>
                                            </div>

                                            <div class="col-sm-1" id="">
                                                <h6 class="mb-0 font-weight-bold">Title Of Vendor</h6>
                                            </div>

                                            <div class="col-sm-3" id="">
                                                <select class="form-select custom-select select2 form-select2 submitted"
                                                    id="titleOfVendor" name="vendor_id">
                                                    <option value="">--------- Select ---------</option>
                                                    {{-- <option value="1" disabled>First Select Company</option> --}}
                                                </select>
                                            </div>

                                            <div class="col-md-5" id="">
                                                <input type="text" placeholder="Vendor Title" id="vendor_title"
                                                    class="form-control submitted" disabled>
                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Invoice Date.</h6>
                                            </div>

                                            <div class="col-md-2" style="padding: 1px;" id="" style="">
                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="date"
                                                        class="form-control custom-placeholder submitted"
                                                        placeholder="Invoice Date." name="invoice_date" id="invoiceDate"
                                                        style="border: 2px solid #c1c1c1;">
                                                </div>
                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Expense Account</h6>
                                            </div>

                                            <div class="col-sm-3">
                                                <select class="form-select custom-select select2 form-select2 submitted"
                                                    readonly id="gl_acc_id" name="gl_acc_code">
                                                    <option value="">--------- Select ---------</option>
                                                    <option value="1" disabled>First Select Company</option>
                                                </select>

                                                @if ($errors->first('gl_acc_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('gl_acc_code') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-5">
                                                <input type="text" placeholder="Expense Account Title" id="gl_title"
                                                    class="form-control submitted" disabled>
                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">DC No.</h6>
                                            </div>

                                            <div class="col-md-2" style="padding: 1px;" id="" style="">
                                                <div class="input-group mb-0 form-input" required style="width: 96.7%;">
                                                    <input type="text"
                                                        class="form-control custom-placeholder submitted"
                                                        placeholder="DC No." name="dc_no" id="dcNo"
                                                        style="border: 2px solid #c1c1c1;">
                                                </div>

                                                @if ($errors->first('dc_no'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('dc_no') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-sm-1" style="padding-right: 0;">
                                                <h6 class="mb-0 font-weight-bold">Type Of Inventory</h6>
                                            </div>

                                            <div class="col-sm-3">
                                                <select class="form-select custom-select select2 form-select2 submitted"
                                                    id="typeInventory" name="inventory_type_code">
                                                    <option value="">--------- Select ---------</option>
                                                </select>

                                                @if ($errors->first('inventory_type_code'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('inventory_type_code') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-5">
                                                <input type="text" placeholder="Inventory Type Title" id="type_title"
                                                    class="form-control submitted" disabled>
                                            </div>

                                            <div class="col-sm-1">
                                                <h6 class="mb-0 font-weight-bold">Delivery Date.</h6>
                                            </div>

                                            <div class="col-md-2" style="padding: 1px;" id="" style="">
                                                <div class="input-group mb-0 form-input" style="width: 96.7%;">
                                                    <input type="date" required
                                                        class="form-control custom-placeholder submitted"
                                                        placeholder="Delivery Date." name="delivery_date"
                                                        id="deliveryDate" style="border: 2px solid #c1c1c1;">
                                                </div>

                                                @if ($errors->first('dc_no'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('dc_no') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-md-1" style="padding-left: 3px;padding-right: 2px;">
                                                <h6 class="mb-0 font-weight-bold">Description</h6>
                                            </div>

                                            <div class="col-md-11">
                                                <div class="input-group mb-1">
                                                    <input type="text" class="form-control submitted" required
                                                        placeholder="Enter Description" name="description"
                                                        id="check_description">
                                                </div>

                                                @if ($errors->first('description'))
                                                    <div class="text-danger">
                                                        {{ $errors->first('description') }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="col-sm-2">
                                                <h6 class="mb-0 font-weight-bold">Upload DC</h6>
                                            </div>
                                            <div class="col-md-4">
                                                <input  type="file" accept=".pdf" name="dc_doc" class="form-control">
                                            </div>

                                        </div>

                                        <div class="table-responsive scrollit m-t-20">
                                            <div align="left">
                                                <button type="button" id="deleteSelected"
                                                    class="btn btn-dribbble submitted"><svg
                                                        xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;"
                                                        width="16" height="16" fill="currentColor"
                                                        class="bi bi-trash" viewBox="0 0 16 16">
                                                        <path
                                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                        <path
                                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                    </svg>Delete
                                                </button>
                                            </div>


                                            <table id="example5"
                                                class=" display appendrowtable nowrap table table-hover table-responsive table-striped table-bordered mb-4"
                                                style="width:100%">
                                                <thead>

                                                    <tr>
                                                        <th style="text-align:center;"> <input type="checkbox"
                                                                id="SelectAllRow">
                                                        </th>
                                                        <th>PO No.</th>
                                                        <th>Project</th>
                                                        <th>Faculty</th>
                                                        <th>institute</th>
                                                        <th>Department</th>
                                                        <th>Item Code</th>
                                                        <th>Title Of Item</th>
                                                        <th>Brand</th>
                                                        <th>Measurement of Unit</th>
                                                        <th>Qty Received</th>
                                                        <th>Unit Price</th>
                                                        <th>Unit Price After Discount</th>
                                                        <th>Total Purchased Price</th>
                                                        <th>Item Specification</th>
                                                        <th class="d-none">Satisfactory Comments</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>

                                                <tfoot style="color: white; background: #333f4f;">
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total Amount</th>
                                                        <th style="text-align:center;" id="totalInput1"></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th style="text-align:center;" id="totalInput2"></th>
                                                        <th></th>
                                                        <th class="d-none"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <div class="d-none">
                                                <input type="text" name="totalInput1" id="totalInput11">
                                                <input type="text" name="totalInput2" id="totalInput22">
                                            </div>
                                        </div>

                                        <div class="row mb-3 m-t-40 align-items-center border pt-0 py-2 rounded d-none row-with-shadow"
                                            style="border-inline: 9px solid #16365c !important;">
                                            <div class="col-md-12">
                                                <div class= "form-group">
                                                    <label class="mb-0 font-weight-bold">Remarks in term of Not
                                                        Satisfied
                                                        but can be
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
                    </div>
                </div>
            </div>

            <div class="col-lg-2 form" style="padding-right: 0;">

                <div class="p-3" style="background: #333f4f;color: white;margin-bottom: 2px;">
                    <h4 class="text-center title font-weight-bold">Documents Attached:</h4>
                </div>

                <div class="card" style="margin-bottom: 0;max-height: 100%;">
                    <!-- Letter Of Indent -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Letter Of Indent</h5>
                        </div>
                        <div class="overflow-auto">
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
                    </div>
                    <!-- Purchase Order -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Purchase Order</h5>
                        </div>
                        <div class="overflow-auto">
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
                    </div>

                    <!-- Request for Quotation -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Request for Quotation
                            </h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="requestForQuotationFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addRequestForQuotationFileBtn" type="button"
                                        class="badge badge-primary"><i class="fa fa-plus-circle"
                                            style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeRequestForQuotationFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Received Quotation -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Received Quotation</h5>
                        </div>
                        <div class="overflow-auto">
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
                    </div>

                    <!-- Email of RFQ -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Email of RFQ</h5>
                        </div>
                        <div class="overflow-auto">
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
                    </div>

                    <!-- Comparative Statement -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Comparative Statement
                            </h5>
                        </div>
                        <div class="overflow-auto">
                            <div class="card-body" style="padding-bottom: 12px;">
                                <ul id="comparativeStatementFileList" class="list-unstyled"></ul>
                                <div class="row" style="display: inline-block;">
                                    <span id="addComparativeStatementFileBtn" type="button"
                                        class="badge badge-primary"><i class="fa fa-plus-circle"
                                            style="margin-right: 3px;"></i>Add File</span>
                                    <span id="removeComparativeStatementFilesBtn" type="button"
                                        class="badge badge-danger">Remove</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Minutes of Purchase Committee -->
                    <div class="card auto-adjust" style="margin-bottom: 0;">
                        <div class="p-1" style="background: #333f4f; color: white;">
                            <h5 class="text-center title font-weight-bold" style="margin: 0px">Minutes of Purchase
                                Committee</h5>
                        </div>
                        <div class="overflow-auto">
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
        </div>
    </form>

    <div class="card show_table" style="display: none">

        <div class="card-body">
            <h4 class="card-title"></h4>
            <h6 class="card-subtitle"></h6>
            <div class="table-responsive  scrollitm-t-40">
                <table id="example23" class="display nowrap text-center table table-hover table-striped table-bordered"
                    cellspacing="0" width="100%">

                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>GRN No.</th>
                            <th>Company</th>
                            <th>Expense Account</th>
                            <th>Inventory Type</th>
                            <th>Invoice No.</th>
                            <th>Dc No.</th>
                            <th>Invoice Date</th>
                            <th>Delivery Date</th>
                            <th>Prepared By</th>
                        </tr>
                    </thead>

                    <tbody>

                        @php
                            $count = 1;
                        @endphp

                        @foreach ($goodsreceivednote as $key => $item)
                            <tr>
                                <td>
                                    <a target="_blank" href="/goods/received/notes/pdf/{{ $item->grn_no }}">
                                        <i style="color: #3a825f;" class="fas fa-print mr-4"></i>
                                    </a>{{ $count }}
                                </td>
                                <td>{{ $item->grn_no }}</td>
                                <td>{{ $item->company_code }}</td>
                                <td>{{ $item->gl_acc }} - {{ $item->gl_acc_code }}</td>
                                <td>{{ $item->type_name }} - {{ $item->inventory_type_code }}</td>
                                <td>{{ $item->invoice_no }}</td>
                                <td>{{ $item->dc_no }}</td>
                                <td>{{ $item->invoice_date }}</td>
                                <td>{{ $item->delivery_date }}</td>
                                <td>{{ $item->created_by }}</td>
                                @php
                                    $count++;
                                @endphp
                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot style=" color: white; background: #333F4F;">
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>

                        </tr>
                    </tfoot>

                </table>
            </div>
        </div>
    </div>

    {{-- <div class="show_table" style="display: none">
        <table id="myDataTable" class="appendrowtable display nowrap table table-hover  table-striped table-bordered"
            style="width:100%;">
            <thead style="color: white; background: #16365c; ">
                <tr>
                    <th align="center" style="width: 10%; text-align: center;font-size: 15px;">SNO.</th>
                    <th align="center" style="width: 20%; text-align: center;font-size: 15px;">GRN No.</th>
                    <th align="center" style="width: 27%; text-align: center;font-size: 15px;">Company</th>
                    <th align="center" style="width: 27%; text-align: center;font-size: 15px;">Invoice No.</th>
                    <th align="center" style="width: 27%; text-align: center;font-size: 15px;">Group Acc ID</th>
                    <th align="center" style="width: 27%; text-align: center;font-size: 15px;">Total Price</th>
                    <th align="center" style="width: 27%; text-align: center;font-size: 15px;">Status</th>

                </tr>
            </thead>

            <tbody id="head_table">
                @php
                    $count = 1;
                @endphp

                @foreach ($goodsreceivednote as $item)
                    <tr>
                        <td><a href="/goods/received/notes/pdf/{{ $item->grn_no }}">{{ $count }}</a></td>
                        <td>{{ $item->grn_no }}</td>
                        <td>{{ $item->company_name }} - {{ $item->company_code }}</td>
                        <td>{{ $item->invoice_no }}</td>
                        <td>{{ $item->group_acc_id }}</td>
                        <td>{{ $item->ttl_of_total_purchase_price }}</td>
                        <td>{{ $item->status }}</td>
                        @php
                            $count++;
                        @endphp
                    </tr>
                @endforeach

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
                </tr>
            </tfoot>
        </table>
    </div> --}}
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
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

    <script>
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

        jQuery('button#view').click(function() {
            jQuery('.form').hide();
            jQuery('.form-width').remove('col-lg-10');
            jQuery('.form-width').addClass('col-lg-12');
            jQuery('.show_table').show()
            jQuery(this).hide();
            jQuery('#form').show();
        });

        jQuery('button#form').click(function() {
            jQuery('.form').show();
            jQuery('.form-width').addClass('col-lg-10');
            jQuery('.form-width').removeClass('col-lg-12');
            jQuery('.show_table').hide()
            jQuery(this).hide();
            jQuery('button#view').show();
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


        $(document).on('input', '.input1', function() {
            var maxQty = parseFloat($(this).attr('max')) || 0;
            var currentValue = parseFloat($(this).val()) || 0;


            if (currentValue > maxQty) {
                alert("The quantity cannot exceed " + maxQty + ".");
                $(this).val(maxQty);
            }

            calculateTotalPrice($(this).closest('tr'));
            TotalPrice();
        });




        $(document).on('input', '.input3', function() {

            calculateTotalPrice($(this).closest('tr'));
            TotalPrice();
        });

        function calculateTotalPrice(row) {
            var unitPrice = parseFloat(row.find('.input3').val()) || 0;
            var quantity = parseFloat(row.find('.input1').val()) || 0;
            var totalPrice = unitPrice * quantity;
            row.find('.input4').val(totalPrice);
        }

        function TotalPrice() {
            var totalQtyReceived = 0.00;
            var totalAmount = 0.00;

            $("#example5 tbody tr").each(function() {
                var quantity = parseFloat($(this).find('.input1').val()) || 0;
                var amount = parseFloat($(this).find('.input4').val()) || 0;
                totalQtyReceived += quantity;
                totalAmount += amount;
            });

            $("#totalInput11").val(totalQtyReceived);
            $("#totalInput1").text(totalQtyReceived.toFixed(2));

            $("#totalInput22").val(totalAmount);
            $("#totalInput2").text(totalAmount.toFixed(2));
        }


        $('#create_form').click(function() {
            window.location.href = "{{ route('goodsreceivednote') }}";
        });


        document.addEventListener('DOMContentLoaded', function() {
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('datePicker').value = today;
        });

        var type_of_inventory = @json($type_of_inventory);


        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var previousData = {
                company_code: null,
                gl_acc_id: null
            };

            var isfirst = 1;
            List = [];

            function loadData() {
                var poNo = $('#po').val();
                // alert(rfpNo);
                count = $('.appendrowtable tbody tr').length;
                $.ajax({
                    url: "{{ route('fetch-po-for-grn') }}",
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        'count': count,
                        isfirst: isfirst,
                        poNo: poNo,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        isfirst = 0;

                        $('.appendrowtable tbody').append(data.append_row);


                        $('#comp_code').empty();
                        $('#comp_code').append('<option value="" disabled>Select</option>');

                        var selectedCompanyCode = data.purchase_order.company_code;
                        var selectedCompanyName = '';

                        data.company_codes.forEach(function(item) {
                            if (item.company_code === selectedCompanyCode) {
                                selectedCompanyName = item.company_name;
                                $('#comp_code').append('<option value="' + item.company_code +
                                    '" selected>' + item.company_code + '</option>');
                            }
                        });

                        $('#company_title, #titlecomp').val(selectedCompanyName).text(
                            selectedCompanyName);

                        var filteredInventoryType = type_of_inventory.filter(function(typeofinventory) {
                            return typeofinventory.company_code === selectedCompanyCode;
                        });

                        window.filteredInventoryType = filteredInventoryType;

                        if (filteredInventoryType.length > 0) {
                            $('#typeInventory').empty();
                            $('#type_title').val('');
                            $('#typeInventory').append(
                                '<option value="" selected>--------- Select ---------</option>');

                            $.each(filteredInventoryType, function(index, typeofinventory) {

                                $('#typeInventory').append('<option value="' + (typeofinventory
                                    .type_code || '') + '">' + (typeofinventory
                                    .type_code || 'No Type Code') + '</option>');
                            });
                        } else {

                            $('#typeInventory').append(
                                '<option value="" selected>No Data found</option>');
                        }


                        $('#titleOfVendor').empty();
                        $('#titleOfVendor').append('<option value="" disabled>Select</option>');
                        var selectedVendorId = data.purchase_order.vendor_id;
                        var selectedVendorName = '';

                        data.vendor_list.forEach(function(item) {
                            if (item.id === selectedVendorId) {
                                selectedVendorName = item.vendor_company_name;
                                $('#titleOfVendor').append('<option value="' + item.id +
                                    '" selected>' + item.id + '</option>');
                            }
                        });

                        $('#vendor_title').val(selectedVendorName);


                        $('#gl_acc_id').empty();
                        $('#gl_acc_id').append('<option value="" disabled>Select</option>');
                        var selectedGlId = data.purchase_order.gl_acc_code;
                        var selectedGlName = '';

                        data.gl_list.forEach(function(item) {
                            if (item.gl_acc_code === selectedGlId) {
                                selectedGlName = item.gl_acc;
                                $('#gl_acc_id').append('<option value="' + item.gl_acc_code +
                                    '" selected>' + item.gl_acc_code + '</option>');
                            }
                        });

                        
                        $('#gl_title').val(selectedGlName);

                        if (data.lst.isfirst == 1) {
                            $('#po').empty().append(
                                '<option value="" selected>--- Select PO No ---</option>');

                            $.each(data.lst.list, function(index, item) {
                                $('#po').append('<option value="' + item.po_no + '">' + item
                                    .po_no + '</option>');
                            });
                        } else if (data.lst.isfirst == 0) {
                            var poNo = $('#po').val();
                            $('#po option').each(function() {
                                if ($(this).val() === poNo) {
                                    $(this).remove();
                                }
                            });

                            $('#po').val("");
                        }
                        var poNo = data.po_no;

                        $('.appendrowtable tbody tr').each(function(index) {
                            var $selectProject = $('#proj_lst' + poNo + index);
                            $selectProject.select2();
                            var projectId = data.purchase_order.products[index]
                                .project_id;

                            var $selectFaculty = $('#fac_lst' + poNo + index);
                            $selectFaculty.select2();
                            var facultyId = data.purchase_order.products[index]
                                .faculty_id;

                            var $selectInstitute = $('#inst_lst' + poNo + index);
                            $selectInstitute.select2();
                            var instituteId = data.purchase_order.products[index]
                                .institute_id;

                            var $selectDepartment = $('#dpt_lst' + poNo + index);
                            $selectDepartment.select2();
                            var departmentId = data.purchase_order.products[index]
                                .department_id;

                            var $selectItem = $('#searchInput' + poNo + index);
                            $selectItem.select2();
                            var itemId = data.purchase_order.products[index].item_code;
                            if (itemId) {
                                $selectItem.val(itemId).trigger('change');
                            }

                            calculateTotal();
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
                $('#typeInventory').change(function() {
                    var selectedTypeCode = $(this).val();
                    var selectedType = filteredInventoryType.find(function(item) {
                        return item.type_code === selectedTypeCode;
                    });

                    if (selectedType) {
                        $('#type_title').val(selectedType.type_name);
                    } else {
                        $('#type_title').val('');
                    }
                });
            }

            function calculateTotal() {
                var total_qty_received = 0;
                var total_of_total_purchased_price = 0;

                $('.input1').each(function() {
                    total_qty_received += parseFloat($(this).val()) || 0;
                });
                $('.input4').each(function() {
                    total_of_total_purchased_price += parseFloat($(this).val()) || 0;
                });

                $('#totalInput1').text(total_qty_received);
                $('#totalInput11').val(total_qty_received);

                $('#totalInput2').text(total_of_total_purchased_price);
                $('#totalInput22').val(total_of_total_purchased_price);
            }

            $('#loadDataBtn').on('click', function() {
                loadData();
            });

            $('#SelectAllRow').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.deleteRowbyCheckbox').prop('checked', true);
                } else {
                    $('.deleteRowbyCheckbox').prop('checked', false);
                }
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');
                selectedRows.closest('tr').remove();
                $('#SelectAllRow').prop('checked', false);
            });

        });
    </script>

@endsection
